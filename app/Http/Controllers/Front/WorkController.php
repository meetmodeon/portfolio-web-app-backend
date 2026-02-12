<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Work;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    function index(){
        $works=Work::orderBy('created_at','DESC')->limit(4)->get();
        return response()->json([
            'status'=>true,
            'data'=>$works
        ],200);
    }
    function loadMore(Request $request){
        $works=Work::orderBy('created_at','DESC')
        ->cursorPaginate(5);
        return response()->json([
            'status'=>true,
            'data'=>$works
        ],200);
    }
}
