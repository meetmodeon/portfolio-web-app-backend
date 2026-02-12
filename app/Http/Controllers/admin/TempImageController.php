<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class TempImageController extends Controller
{
    public function index()
    {
        $images = TempImage::orderBy('created_at', 'DESC')->get();

        return response()->json([
            'status' => true,
            'data' => $images
        ], 200);
    }
    public function getLatestCV()
    {
        $pdfs = TempImage::where('name', 'like', '%.pdf')
            ->orWhere('name', 'like', '%.PDF')
            ->orderBy('created_at', 'desc')
            ->first();
        return response()->json([
            'status'=>true,
            'data'=>$pdfs
        ],200);
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|mimes:png,jpg,jpeg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message'=>$validator->errors()->first('image'),
                'errors' => $validator->errors()
            ],422);
        }

        $image = $request->image;

        $ext = $image->getClientOriginalExtension();
        $imageName = strtotime('now') . '.' . $ext;

        $model = new TempImage();
        $model->name = $imageName;
        $model->save();

        $mainPath = public_path("uploads/temp");
        if (!file_exists($mainPath)) mkdir($mainPath, 0755, true);
        $image->move($mainPath, $imageName);

        $sourcePath = public_path("uploads/temp/" . $imageName);
        $destPath = public_path('uploads/temp/thumb/' . $imageName);
        $manager = new ImageManager(Driver::class);
        $image = $manager->read($sourcePath);
        $image->coverDown(300, 300);
        $image->save($destPath);


        return response()->json([
            'status' => true,
            'data' => $model,
            'message' => "Image uploaded successfully."
        ]);
    }

    public function storePdf(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:pdf|max:20240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $file = $request->file('file');
        $fileName = strtotime('now') . '.' . $file->getClientOriginalExtension();

        $model = new TempImage();
        $model->name = $fileName;
        $model->save();

        $path = public_path('uploads/temp/pdfs');
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        $file->move($path, $fileName);

        return response()->json([
            'status' => true,
            'data' => $model,
            'message' => 'PDF uploaded successfuully'
        ], 200);
    }
    public function getAllPdf(Request $request)
    {
        $perPage = $request->per_page ?? 5;
        $pdfs = TempImage::where('name', 'like', '%.pdf')
            ->orWhere('name', 'like', '%.PDF')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        if ($pdfs->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No PDF files found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $pdfs
        ], 200);
    }
    public function show($id)
    {
        $image = TempImage::find($id);
    }

    public function destroy($id)
    {
        $tempImage = TempImage::find($id);
        if (!$tempImage) {
            return response()->json([
                'status' => false,
                'errors' => "Pdf not found"
            ], 404);
        }
        File::delete(public_path('uploads/temp/pdfs/' . $tempImage->name));
        $tempImage->delete();
        return response()->json([
            'status' => true,
            'message' => "Pdf deleted successfully!!!"
        ], 200);
    }
}
