<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Requirement;
use Illuminate\Support\Facades\Validator;

class RequirementController extends Controller
{
    // This method will return all requirements of a course 
    public function index (Request $request) {
         $requirements = Requirement::where('course_id' , $request->course_id)->get();
         return response()->json([
            'status' => 200 ,
            'data' => $requirements 
         ] , 200);
    }
    
    // This method will save / store a requirement 
    public function store (Request $request) {
          $validator  = Validator::make($request->all() , [
            'requirement' => 'required' ,
            'course_id' => 'required'
          ]);

          if ($validator->fails()) {
            return response()->json([
                'status' => 400 ,
                'errors' =>$validator->errors()
            ],400);
          } 

          $requirement =  new Requirement() ;
          $requirement->course_id = $request->course_id ;
          $requirement->text = $request->requirement ;
          $requirement->sort_order = 1000 ;
          $requirement->save() ;

          return response()->json([
            'status' => 200 , 
            'data' => $requirement ,
            'message' => 'Requirement added successfully' 
          ]);

    } 
    // This method will update a requirement
     public function update ($id , Request $request) {

        $requirement = Requirement::find($id); 

        if ($requirement == null) {
             return response()->json([
                'status' => 404 ,
                'message' => 'Requirement not found' ,
            ],404);
        }

        $validator  = Validator::make($request->all() , [
            'requirement' => 'required'
          ]);

          if ($validator->fails()) {
            return response()->json([
                'status' => 400 ,
                'errors' =>$validator->errors()
            ],400);
          } 

          $requirement->text = $request->requirement ;
          
          $requirement->save() ;

          return response()->json([
            'status' => 200 , 
            'data' => $requirement ,
            'message' => 'Requirement updated successfully' 
          ]);

     }

    // This method will delete a requirement 

    public function delete ($id) {
       $requirement = Requirement::find($id);

         if ($requirement == null) {
             return response()->json([
                'status' => 404 ,
                'message' => 'Requirement not found' ,
            ],404);
        }

         $requirement->delete();

         return response()->json([
            'status' => 200 , 
            'message' => 'Requirement deleted successfully' 
          ]);

    } 
}
