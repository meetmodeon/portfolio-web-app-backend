<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Bio;
use Illuminate\Http\Request;

class BioController extends Controller
{
    
 function latestBio(){
        $bio=Bio::orderBy('created_at','DESC')
        ->first();
        return response()->json([
            'status'=>true,
            'data'=>$bio
        ],200);
    }
}
