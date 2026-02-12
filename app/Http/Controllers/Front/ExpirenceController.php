<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Expirence;
use Illuminate\Http\Request;

class ExpirenceController extends Controller
{
    function index(){
        $expirences=Expirence::orderBy('created_at','DESC')
        ->limit(4)
        ->get();
        return response()->json([
            'status'=>true,
            'data'=>$expirences
        ],200);

    }
    function loadMore(Request $request){
        $expirences=Expirence::orderBy('id','desc')
        ->cursorPaginate(5);

        return response()->json([
            'status'=>true,
            'data'=>$expirences
        ],200);
    }
}
