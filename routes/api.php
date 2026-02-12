<?php

use App\Http\Controllers\admin\BioController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\ExpirenceController;
use App\Http\Controllers\admin\TempImageController;
use App\Http\Controllers\admin\TestimonialController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\WorkController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Front\BioController as FrontBioController;
use App\Http\Controllers\Front\ExpirenceController as FrontExpirenceController;
use App\Http\Controllers\Front\TestimonialController as FrontTestimonialController;
use App\Http\Controllers\Front\WorkController as FrontWorkController;
use Illuminate\Support\Facades\Route;

Route::post('authenticate',[AuthController::class,'authenticate']);
Route::get('bio/latest',[FrontBioController::class,'latestBio']);

Route::get('expirence/front',[FrontExpirenceController::class,'index']);
Route::get('expirence/loadMore',[FrontExpirenceController::class,'loadMore']);

Route::get('work/front',[FrontWorkController::class,'index']);
Route::get('work/loadMore',[FrontWorkController::class,'loadMore']);

Route::get('testimonial/front',[FrontTestimonialController::class,'latestData']);
Route::get('/php-info',fn ()=>phpinfo());

Route::get('front/temp-pdf',[TempImageController::class,'getLatestCV']);

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::group(['middleware'=>['auth:sanctum']],function(){
    Route::get('dashboard',[DashboardController::class,'index']);
    Route::get('logout',[AuthController::class,'logout']);

    //Bio operation
    Route::post('bio',[BioController::class,'store']);
    Route::get('bio',[BioController::class,'index']);
    Route::get('bio/{id}',[BioController::class,'show']);
    Route::put('bio/{id}',[BioController::class,'update']);
    Route::delete('bio/{id}',[BioController::class,'destroy']);

    //expirence
    Route::post('expirence',[ExpirenceController::class,'store']);
    Route::get('expirence',[ExpirenceController::class,'index']);
    Route::get('expirence/{id}',[ExpirenceController::class,'show']);
    Route::put('expirence/{id}',[ExpirenceController::class,'update']);
    Route::delete('expirence/{id}',[ExpirenceController::class,'destroy']);

    //Work
    Route::post('work',[WorkController::class,'store']);
    Route::get('work',[WorkController::class,'index']);
    Route::get('work/{id}',[WorkController::class,'show']);
    Route::put('work/{id}',[WorkController::class,'update']);
    Route::delete('work/{id}',[WorkController::class,'destroy']);

    //Testimonials
    Route::post('testimonial',[TestimonialController::class,'store']);
    Route::get('testimonial',[TestimonialController::class,'index']);
    Route::get('testimonial/{id}',[TestimonialController::class,'show']);
    Route::put('testimonial/{id}',[TestimonialController::class,'update']);
    Route::delete('testimonial/{id}',[TestimonialController::class,'destroy']);

    //User Info 
    Route::get('user',[UserController::class,'getUser']);
    Route::post('user',[UserController::class,'updatePassword']);
    

    //Store image/pdfs
    Route::post('temp-pdf',[TempImageController::class,'storePdf']);
    Route::delete('temp-pdf/{id}',[TempImageController::class,'destroy']);
    Route::get('temp-pdf',[TempImageController::class,'getAllPdf']);
    Route::Post('temp-image',[TempImageController::class,'store']);
    Route::get('temp-image',[TempImageController::class,'index']);
});
