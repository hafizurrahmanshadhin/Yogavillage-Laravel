<?php

namespace App\Http\Controllers\Api;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Validator;

class ChatMessageController extends Controller
{
    use ApiResponse; // Use the trait

    /**
     ** Get messages between the authenticated user and another user
     *
     * @param User $user
     * @param Request $request
     * @return JsonResponse
     */
    public function GetMessages(Request $request, int $receiver_id): JsonResponse {
        try {
            DB::beginTransaction();
            $user = auth()->user();

            if (!$user) {
                return $this->error([], 'User not authenticated', 401);
            }

            $myMessages = ChatMessage::where(function ($query) use ($receiver_id, $user) {
                $query->where('sender_id', $receiver_id)
                      ->where('receiver_id', $user->id);
            })->update(['status' => 'read']);

            $messages = ChatMessage::where(function ($query) use ($receiver_id, $user) {
                $query->where('sender_id', $user->id)
                    ->where('receiver_id', $receiver_id);
            })
                ->orWhere(function ($query) use ($receiver_id, $user) {
                    $query->where('sender_id', $receiver_id)
                        ->where('receiver_id', $user->id);
                })
                ->with([
                    'sender:id,name,avatar',
                    // 'receiver:id,name,avatar',
                ])
                ->latest()
                ->get();

            DB::commit();
            return $this->success($messages, 'Messages retrieved successfully', 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error retrieving messages: ' . $e->getMessage(), ['exception' => $e]);
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     *! Send a message to another user
     *
     * @param User $user
     * @param Request $request
     * @return JsonResponse
     */
    public function SendMessage(Request $request, int $receiver_id): JsonResponse {
        try {

            $validator = Validator::make($request->all(), [
                'message' => 'nullable|string|required_without:attachment',
                'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mp3,mov,avi,doc,docx,pdf,xls,xlsx,txt|max:10240|required_without:message',
            ], [
                'attachment.mimes' => 'Only images, videos, audios and documents are allowed.',
                'attachment.max'   => 'The attachment must not be greater than 10MB.',
            ]);

            if ($validator->fails()) {
                return $this->error([], $validator->errors()->first(), 422);
            }

            $user = auth()->user();

            if (!$user) {
                return $this->error([], 'User not authenticated', 401);
            }

            $attachmentPath = null;
            $attachmentName = null;
            $attachmentType = null;

            //? Handle file upload if present
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');

                //* Determine the attachment type
                $mimeType = $file->getMimeType();
                if (str_starts_with($mimeType, 'image/')) {
                    $attachmentType = 'image';
                } elseif (str_starts_with($mimeType, 'video/')) {
                    $attachmentType = 'video';
                } elseif (str_starts_with($mimeType, 'audio/')) {
                    $attachmentType = 'audio';
                } else {
                    $attachmentType = 'document';
                }

                //! Use the Helper::fileUpload method
                $attachmentPath = storeFile($file, 'attachments');

                //* Store the original name of the file
                $attachmentName = $file->getClientOriginalName();
            }

            $message = ChatMessage::create([
                'sender_id'   => $user->id,
                'receiver_id' => $receiver_id,
                'text'        => $request->message,
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
                'attachment_type' => $attachmentType,
            ]);

            //* Broadcast the message
            broadcast(new MessageSent($message))->toOthers();


            return $this->success($message, 'Message sent successfully', 200);
        } catch (Exception $e) {
            Log::error('Error sending message: ' . $e->getMessage(), ['exception' => $e]);
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     *! Get Users List With Last Message API
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getUsersWithLastMessage(Request $request) {
        try {

            $authUser = $request->user();

            if (!$authUser) {
                return $this->error([], 'User not authenticated', 401);
            }

            $userId = $authUser->id;

            $subQuery = ChatMessage::query()
                        ->select(
                            DB::raw('LEAST(sender_id, receiver_id) as conversation_id'),
                            DB::raw('GREATEST(sender_id, receiver_id) as conversation_id_max'),
                            DB::raw('MAX(id) as last_message_id')
                        )
                        ->where('receiver_id', $userId)
                        ->orWhere('sender_id', $userId)
                        ->groupBy(DB::raw('LEAST(sender_id, receiver_id), GREATEST(sender_id, receiver_id)'));

            $messages = ChatMessage::query()
                        ->joinSub($subQuery, 'latest_messages', function ($join) {
                            $join->on('chat_messages.id', '=', 'latest_messages.last_message_id');
                        })
                        ->withCount('unread')
                        ->with('sender:id,name,avatar,offline_at')
                        ->orderByDesc('chat_messages.id')
                        ->get();

            return $this->success($messages, 'Users with last message retrieved successfully', 200);
        } catch (Exception $e) {
            Log::error('Error retrieving users with last message: ' . $e->getMessage(), ['exception' => $e]);
            return $this->error([], $e->getMessage(), 500);
        }
    }
}
