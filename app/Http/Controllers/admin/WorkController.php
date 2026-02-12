<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TempImage;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class WorkController extends Controller
{
    //

    function index(Request $request)
    {
        $perPage=$request->per_page??10;
        $work = Work::orderBy('created_at', 'DESC')
            ->paginate($perPage);
        return response()->json([
            'status' => true,
            'data' => $work
        ], 200);
    }
    function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'details' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $work = new Work();
        $work->name = $request->name;
        $work->details = $request->details;
        $work->tags = $request->tags;
        $work->save();

        if ($request->imageId && $request->imageId > 0) {
            $tempImage = TempImage::find($request->imageId);
            if ($tempImage != null) {
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName = strtotime('now') . $work->id . '.' . $ext;

                $sourcePath = public_path('uploads/temp/' . $tempImage->name);
                $destPath = public_path('uploads/work/large/' . $fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($sourcePath);
                $image->scale(1200);
                $image->save($destPath);
                $work->image = $fileName;
                $work->save();
            }

            return response()->json([
                'status' => true,
                'data' => 'Work add successfully!!!'
            ], 201);
        }
    }
    function show($id)
    {
        $work = Work::find($id);
        if ($work == null) {
            return response()->json([
                'status' => false,
                'errors' => 'Work not found'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'data' => $work
        ], 200);
    }
    function update(Request $request, $id)
    {
        $work = Work::find($id);
        if ($work == null) {
            return response()->json([
                'status' => false,
                'errors' => "Work not found"
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'details' => 'required|string|max:5000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $work->name = $request->name;
        $work->details = $request->details;
        $work->tags = $request->tags;
        $work->save();

        if ( $request->imageId && $request->imageId > 0) {
            $oldImage = $work->image;
            $tempImage = TempImage::find($request->imageId);
            if ($tempImage != null) {
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName = strtotime('now') . $work->id . '.' . $ext;

                $sourcePath = public_path('uploads/temp/' . $tempImage->name);
                $destPath = public_path('uploads/work/large/' . $fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($sourcePath);
                $image->scale(1200);
                $image->save($destPath);
                $work->image = $fileName;
                $work->save();
                if ($oldImage != null) {
                    File::delete(public_path('uploads/work/large/' . $oldImage));
                }
            }
        }
        return response()->json([
            'status' => true,
            'data' => 'Work updated successfully!!!'
        ], 200);
    }
    function destroy($id)
    {
        $work = Work::find($id);
        if ($work == null) {
            return response()->json([
                'status' => false,
                'errors' => "Work not found"
            ], 404);
        }
        if ($work->image != '') {
            File::delete('uploads/work/large/' . $work->image);
        }
        $work->delete();

        return response()->json([
            'status' => true,
            'data' => "work deleted successfully!!!"
        ], 200);
    }
}
