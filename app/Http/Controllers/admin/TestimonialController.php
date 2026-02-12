<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TempImage;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class TestimonialController extends Controller
{
    function index(Request $request){
        $perPage=$request->per_page??10;
        $testimonials=Testimonial::orderBy('created_at','DESC')->paginate($perPage);

        return response()->json([
            'status'=>true,
            'data'=>$testimonials
        ],200);

    }
    function store(Request $request){
        $validator=Validator::make($request->all(),[
            'name'=>'required|string|max:255',
            'feed_back'=>'required|string|max:5000',
        ]);

        if($validator->fails()){
            return response()->json([
                'status'=>false,
                'errors'=>$validator->errors()
            ],422);
        }

        $testimonial=new Testimonial();
        $testimonial->name=$request->name;
        $testimonial->feed_back=$request->feed_back;
        $testimonial->position=$request->position;
        $testimonial->save();
        
        if($request->imageId>0){
            $tempImage=TempImage::find($request->imageId);
            if($tempImage != null){
                $extArray= explode('.',$tempImage->name);
                $ext= last($extArray);
                $fileName=strtotime('now').$testimonial->id.'.'.$ext;

                $sourcePath= public_path('uploads/temp/'.$tempImage->name);
                $destPath=public_path('uploads/testimonial/small/'.$fileName);
                $manager=new ImageManager(Driver::class);
                $image= $manager->read($sourcePath);
                $image->coverDown(300,300);
                $image->save($destPath);

                $testimonial->image=$fileName;
                $testimonial->save();
            }
        }

        return response()->json([
            'status'=>true,
            'message'=>'Testimonial add successfully!!!'
        ],201);

    }
    function update(Request $request,$id){
        $testimonial=Testimonial::find($id);
        if($testimonial == null){
            return response()->json([
                'status'=>false,
                'errors'=>'Testimonial not found'
            ],404);
        }

         $validator=Validator::make($request->all(),[
            'name'=>'required|string|max:255',
            'feed_back'=>'required|string|max:5000',
        ]);

        if($validator->fails()){
            return response()->json([
                'status'=>false,
                'errors'=>$validator->errors()
            ],422);
        }

        $testimonial->name=$request->name;
        $testimonial->feed_back=$request->feed_back;
        $testimonial->position=$request->position;
        $testimonial->save();
        
        if( $request->imageId && $request->imageId>0){
            $oldImage=$testimonial->image;
            $tempImage=TempImage::find($request->imageId);
            if($tempImage != null){
                $extArray= explode('.',$tempImage->name);
                $ext= last($extArray);
                $fileName=strtotime('now').$testimonial->id.'.'.$ext;

                $sourcePath= public_path('uploads/temp/'.$tempImage->name);
                $destPath=public_path('uploads/testimonial/small/'.$fileName);
                $manager=new ImageManager(Driver::class);
                $image= $manager->read($sourcePath);
                $image->coverDown(300,300);
                $image->save($destPath);

                $testimonial->image=$fileName;
                $testimonial->save();
            }
            if($oldImage != ''){
                File::delete(public_path('uploads/testimonial/small/'.$oldImage));
            }
        }

        return response()->json([
            'status'=>true,
            'message'=>'Testimonial updated successfully!!!'
        ],201);



    }
    function show($id){
        $testimonial=Testimonial::find($id);
        if($testimonial==null){
            return response()->json([
                'status'=>false,
                'errors'=>'Testimonial not found'
            ],404);
        }

        return response()->json([
            'status'=>true,
            'data'=>$testimonial
        ],200);
    }
    function destroy($id){
        $testimonial=Testimonial::find($id);
        if($testimonial==null){
            return response()->json([
                'status'=>false,
                'errors'=>'Testimonial not found'
            ],404);
        }
        if($testimonial->image != ''){
            File::delete(public_path('uploads/testimonial/small/'.$testimonial->image));
        }
        $testimonial->delete();

        return response()->json([
            'status'=>true,
            'message'=>'Testimonial deleted successfully!!!'
        ],200);
    }
}
