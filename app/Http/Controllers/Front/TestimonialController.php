<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    function latestData(){
        $testimonials=Testimonial::orderBy('created_at','DESC')->get();
        return response()->json([
            'status'=>true,
            'data'=>$testimonials
        ],200);
    }
}
