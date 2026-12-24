<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\StudentController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\UserAuthController;


Route::group(['middleware'=>"auth:sanctum"],function(){


Route::get('students',[StudentController::class,'list']);
// Route::post('add',[StudentController::class,'addStudent']);
Route::post('add-student',[StudentController::class,'addStudent']);
Route::put('update-student',[StudentController::class,'updateStudent']);
Route::delete('delete-student/{id}',[StudentController::class,'deleteStudent']);
Route::resource('member', MemberController::class);
Route::post('login',[UserAuthController::class,'login']);
Route::post('signup',[UserAuthController::class,'signup']);

});


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get("/test",function(){
    return["name"=>"parvez alam", 'channel'=>"code step by step"];
});


