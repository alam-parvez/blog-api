<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;

class StudentController extends Controller
{
    //
    function list()
    {
        return Student::all();
    }


    function addStudent(Request $request)
    {


        $student = new Student();
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        if ($student->save()) {
            return ["result" => "Student added"];
        } else {
            return ["result" => "Student failed"];
        }
    }

    function updateStudent(Request $request)
    {
        // return "update student";
        $student = Student::find($request->id);
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        if ($student->save()) {
            return ["result" => "Student details updated"];
        } else {
            return ["result" => "Student details upload failed"];
        }
    }


     function deleteStudent($id){
        // return $id;
        $student = Student::destroy($id);
        if($student){
            return ['result'=>"student record deleted"];

        }
        else{
            return ['result'=>"student record not deleted"];
        }

    }
}
