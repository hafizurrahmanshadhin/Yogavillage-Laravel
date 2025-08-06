<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Category;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Http\JsonResponse;

class AdController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {

            $data = Ad::where('user_id', auth()->id())->latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title', function ($data) {
                    $page_content       = $data->title;
                    $short_page_content = strlen($page_content) > 40 ? substr($page_content, 0, 40) . '...' : $page_content;
                    return '<p>' . $short_page_content . ' </p>';
                })
                ->addColumn('image_url', function ($data) {
                    $url = asset($data->image);
                    $image = '<img src="'. $url .'" width="100px">';

                    return $image;
                })
                ->addColumn('category', function ($data) {

                    return $data->category->name;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.ad.edit', ['id' => $data->id]) . '" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="' . route('admin.ad.single', ['id' => $data->id]) . '" class="btn btn-success text-white" title="Edit">
                                <i class="bi bi-eye"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['image_url','category', 'action', 'title'])
                ->make(true);
        }
        return view('backend.layouts.ad.index');
    }

    public function create() {
        $categories = Category::where('status', 'active')->get();
        return view('backend.layouts.ad.create', compact('categories'));
    }

    public function store(Request $request) {

        $request->validate([
            'category' => 'required|integer|exists:categories,id',
            'image' => 'required|image|mimes:png,jpg,jpeg|max:4048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'gender' => 'required|string|in:male,female,others',
            'price' => 'required|numeric',
            'email' => 'required|email',
            'number' => 'required|numeric',
        ], [
            'gender.in' => 'The selected gender is invalid.',
        ]);

        try {

            if ($request->hasFile('image')) {
                $image                        = $request->file('image');
                $imageName                    = uploadImage($image, 'Ad');
            }

            $ad = Ad::create([
                'user_id' => auth()->user()->id,
                'category_id' => $request->category,
                'image' => $imageName,
                'title' => $request->title,
                'description' => $request->description,
                'location' => $request->location,
                'gender' => $request->gender,
                'price' => $request->price,
                'email' => $request->email,
                'number' => $request->number,
            ]);

            return to_route('admin.ad.index')->with('t-success', 'New Ad Created');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit(int $id) {
        $data = Ad::findOrFail($id);
        $categories = Category::where('status', 'active')->get();
        return view('backend.layouts.ad.edit', compact('data', 'categories'));
    }

    public function update(Request $request, $id) {

        $request->validate([
            'category' => 'required|integer|exists:categories,id',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:4048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'gender' => 'required|string|in:male,female,others',
            'price' => 'required|numeric',
            'email' => 'required|email',
            'number' => 'required|numeric',
        ], [
            'gender.in' => 'The selected gender is invalid.',
        ]);

        $data = Ad::findOrFail($id);
        if ($request->hasFile('image')) {

            if ($data->image) {
                $previousImagePath = public_path($data->image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            $image                        = $request->file('image');
            $imageName                    = uploadImage($image, 'Ad');
        } else {
            $imageName = $data->image;
        }

        try {

            $data->update([
                'user_id' => auth()->id(),
                'category_id' => $request->category,
                'image' => $imageName,
                'title' => $request->title,
                'description' => $request->description,
                'location' => $request->location,
                'gender' => $request->gender,
                'price' => $request->price,
                'email' => $request->email,
                'number' => $request->number,
            ]);

            return to_route('admin.ad.index')->with('t-success', 'Ad Updated!');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function destroy(int $id): JsonResponse {
        $data = Ad::findOrFail($id);
        if ($data->image) {
            $previousImagePath = public_path($data->image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $data->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

    public function single(int $id) {
        $data = Ad::findOrFail($id);
        return view('backend.layouts.ad.single', compact('data'));
    }
}
