<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Http\JsonResponse;

class BannerController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {

            $data = Banner::latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image_url', function ($data) {
                    $url = asset($data->image_url);
                    $image = '<img src="'. $url .'" width="100px">';

                    return $image;
                })
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.banner.edit', ['id' => $data->id]) . '" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['image_url', 'status', 'action'])
                ->make(true);
        }
        return view('backend.layouts.banner.index');
    }

    public function create() {
        return view('backend.layouts.banner.create');
    }

    public function store(Request $request) {

        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg|max:4048',
            'title' => 'required|string',
            'price' => 'required|numeric',
            'address' => 'required|string',
            'gender' => 'required|string|in:male,female,others',
        ]);

        if ($request->hasFile('image')) {
            $image                        = $request->file('image');
            $imageName                    = uploadImage($image, 'Banner');
        }

        try {

            Banner::create([
                'title'=> $request->title,
                'address'=> $request->address,
                'price'=> $request->price,
                'gender'=> $request->gender,
                'image_url'=> $imageName,
            ]);

            return to_route('admin.banner.index')->with('t-success', 'New Banner Created');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id) {
        $banner = Banner::findOrFail($id);
        return view('backend.layouts.banner.edit', compact('banner'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:4048',
            'title' => 'required|string',
            'price' => 'required|numeric',
            'address' => 'required|string',
            'gender' => 'required|string|in:male,female,others',
        ]);

        $data = Banner::findOrFail($id);
        if ($request->hasFile('image')) {

            if ($data->image_url) {
                $previousImagePath = public_path($data->image_url);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            $image                        = $request->file('image');
            $imageName                    = uploadImage($image, 'Banner');
        }else {
            $imageName = $data->image_url;
        }

        try {

            Banner::where('id', $id)->update([
                'title'=> $request->title,
                'address'=> $request->address,
                'price'=> $request->price,
                'gender'=> $request->gender,
                'image_url'=> $imageName,
            ]);

            return to_route('admin.banner.index')->with('t-success', 'Banner Updated');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function status(int $id): JsonResponse {
        $data = Banner::findOrFail($id);
        if ($data->status == 'inactive') {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        }
    }

    public function destroy(int $id): JsonResponse {
        $theme = Banner::findOrFail($id);
        if ($theme->image_url) {
            $previousImagePath = public_path($theme->image_url);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $theme->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}
