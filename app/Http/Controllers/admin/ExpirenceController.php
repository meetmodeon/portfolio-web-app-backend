<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Expirence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use function PHPUnit\Framework\isEmpty;

class ExpirenceController extends Controller
{
    function index(Request $request)
    {
        $perPage=$request->per_page??10;
        $expirences=Expirence::orderBy('created_at','DESC')->paginate($perPage);
        if($expirences==null){
            return response()->json([
                'status'=>false,
                'errors'=>'No any expirence found'
            ],404);
        }
        return response()->json([
            'status'=>true,
            'data'=>$expirences
        ],200);
    }
    function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'companyName' => 'required|string|max:255',
            'jobTitle' => 'required|string|max:255',
            'jobDetails' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $expirence = new Expirence();
        $expirence->companyName = $request->companyName;
        $expirence->jobTitle = $request->jobTitle;
        $expirence->jobDetails = $request->jobDetails;
        $expirence->startAt = $request->startAt;
        $expirence->endAt = $request->endAt;
        $expirence->save();

        return response()->json([
            'status' => true,
            'message' => 'Exprience add successfully!'
        ], 201);
    }
    function update(Request $request, $id)
    {
        $expirence = Expirence::find($id);

        if ($expirence == null) {
            return response()->json([
                'status' => false,
                'errors' => "Expirence not found"
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'companyName' => 'required|string|max:255',
            'jobTitle' => 'required|string|max:255',
            'jobDetails' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $expirence->companyName = $request->companyName;
        $expirence->jobTitle = $request->jobTitle;
        $expirence->jobDetails = $request->jobDetails;
        $expirence->startAt = $request->startAt;
        $expirence->endAt = $request->endAt;
        $expirence->save();

        return response()->json([
            'status' => true,
            'message' => 'Exprience updated successfully!'
        ], 201);
    }
    function show($id)
    {
        $expirence = Expirence::find($id);
        if ($expirence == null) {
            return response()->json([
                'status' => false,
                'errors' => 'Expirence not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $expirence
        ], 200);
    }
    function destroy($id)
    {
        $expirence = Expirence::find($id);
        if ($expirence == null) {
            return response()->json([
                'status' => false,
                'errors' => 'Expirence not found'
            ], 404);
        }

        $expirence->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Deleted expirence successfully!!!'
        ],200);
    }
}
