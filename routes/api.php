<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\front\AccountController ;
use App\Http\Controllers\front\CourseController ;
use App\Http\Controllers\front\OutecomeController ;
use App\Http\Controllers\front\RequirementController ;


Route::post('/register' , [AccountController::class , 'register']);
Route::post('/login' , [AccountController::class , 'authenticate']); 

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum'])->group( function () {
    Route::post('/courses' , [CourseController::class , 'store']); 
    Route::get('/courses/meta-data' , [CourseController::class , 'metaData']); 
    Route::get('/courses/{id}' , [CourseController::class , 'show']);  
    Route::put('/courses/{id}' , [CourseController::class , 'update']);  
    Route::post('/save-course-image/{id}' , [CourseController::class , 'saveCourseImage']);

    //Outcome routes
     Route::get('/outcomes' , [OutecomeController::class , 'index']); 
     Route::post('/outcomes' , [OutecomeController::class , 'store']); 
     Route::put('/outcomes/{id}' , [OutecomeController::class , 'update']); 
     Route::delete('/outcomes/{id}' , [OutecomeController::class , 'delete']); 
     Route::post('/sort-outcomes' , [OutecomeController::class , 'sortOutecomes']);  
     //Requirement routes
     Route::get('/requirements' , [RequirementController::class , 'index']); 
     Route::post('/requirements' , [RequirementController::class , 'store']); 
     Route::put('/requirements/{id}' , [RequirementController::class , 'update']); 
     Route::delete('/requirements/{id}' , [RequirementController::class , 'delete']); 
});

