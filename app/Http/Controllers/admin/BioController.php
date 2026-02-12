<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Bio;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class BioController extends Controller
{
    function index(Request $request)
    {
        $perPage=$request->per_page??10;
        $bios = Bio::orderBy('created_at', 'DESC')->paginate($perPage);

        return response()->json([
            'status' => true,
            'data' => $bios
        ]);
    }



    function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'short_desc' => 'required|string|max:500',
            'address' => 'required|string|max:255',
            'social_links' => 'nullable|array',
            'desc'=>'required|string|max:5000'
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $bio = new Bio();
        $bio->name = $request->name;
        $bio->short_desc = $request->short_desc;
        $bio->address = $request->address;
        $bio->social_links = $request->social_links;
        $bio->desc= $request->desc;
        $bio->skills= $request->skills;
        $bio->save();

        if ($request->bioImageId > 0) {
            $tempImage = TempImage::find($request->bioImageId);
            if ($tempImage != null) {
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName = strtotime('now') . $bio->id . '.' . $ext;

                $sourcePath = public_path('uploads/temp/' . $tempImage->name);
                $destPath = public_path('uploads/bio/small/' . $fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($sourcePath);
                $image->coverDown(300, 300);
                $image->save($destPath);
                $bio->bioImage = $fileName;
                $bio->save();
            }
        }
        if ($request->aboutImageId > 0) {
            $tempImage = TempImage::find($request->aboutImageId);
            if ($tempImage != null) {
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName = strtotime('now') . $bio->id . '.' . $ext;

                $sourcePath = public_path('uploads/temp/' . $tempImage->name);
                $destPath = public_path('uploads/bio/large/' . $fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($sourcePath);
                $image->scaleDown(1200);
                $image->save($destPath);
                $bio->aboutImage = $fileName;
                $bio->save();
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Bio added successfully!'
        ], 201);
    }
    function show($id)
    {
        $bio = Bio::find($id);
        if ($bio == null) {
            return response()->json([
                'status' => false,
                'message' => 'Bio not found'
            ], 404);
        }


        return response()->json([
            'status' => true,
            'data' => $bio
        ], 200);
    }

    function update(Request $request, $id)
    {
        $bio = Bio::find($id);

        if ($bio == null) {
            return response()->json([
                'status' => false,
                'message' => "Bio is not found"
            ], 500);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'short_desc' => 'required|string|max:500',
            'address' => 'required|string|max:255',
            'social_links' => 'nullable|array',
            'desc' => "required|string|max:5000"
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $bio->name = $request->name;
        $bio->short_desc = $request->short_desc;
        $bio->address = $request->address;
        $bio->social_links = $request->social_links;
        $bio->desc=$request->desc;
        $bio->skills=$request->skills;
        $bio->save();

        if ($request->bioImageId > 0) {
            $oldImage = $bio->bioImage;
            $tempImage = TempImage::find($request->bioImageId);
            if ($tempImage != null) {
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName = strtotime('now') . $bio->id . '.' . $ext;

                $sourcePath = public_path('uploads/temp/' . $tempImage->name);
                $destPath = public_path('uploads/bio/small/' . $fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($sourcePath);
                $image->coverDown(300, 300);
                $image->save($destPath);
                $bio->bioImage = $fileName;
                $bio->save();
                if ($oldImage != '') {
                    File::delete(public_path('uploads/bio/small/' . $oldImage));
                }
            }
        }
        if ($request->aboutImageId > 0) {
            $oldImage = $bio->aboutImage;
            $tempImage = TempImage::find($request->aboutImageId);
            if ($tempImage != null) {
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName = strtotime('now') . $bio->id . '.' . $ext;

                $sourcePath = public_path('uploads/temp/' . $tempImage->name);
                $destPath = public_path('uploads/bio/large/' . $fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($sourcePath);
                $image->scaleDown(1200);
                $image->save($destPath);
                $bio->aboutImage = $fileName;
                $bio->save();
                if ($oldImage != '') {
                    File::delete(public_path('uploads/bio/large/' . $oldImage));
                }
            }
        }
        return response()->json([
            'status' => true,
            'message' => 'Bio updated successfully!'
        ], 200);
    }

    function destroy($id)
    {
        $bio = Bio::find($id);

        if ($bio == null) {
            return response()->json([
                'status' => false,
                'message' => "Bio not found"
            ], 500);
        }

        if ($bio->bioImage != '') {
            File::delete(public_path('uploads/bio/small/' . $bio->bioImage));
        }
        if($bio->aboutImage != ''){
            File::delete(public_path('uploads/bio/large/'.$bio->aboutImage));
        }
        $bio->delete();
        return response()->json([
            'status' => true,
            'message' => 'Bio is deleted successfully'
        ], 200);
    }
}
