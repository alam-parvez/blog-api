<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;



class StudentController extends Controller
{
    //
    function list()
    {
        return Student::all();
    }


    function addStudent(Request $request)
    {
        $rules = array(
            'name' => 'required | min:2 | max:10 ',
            'email' => 'email | required',
            'phone' => 'required'
        );
        $validation = Validator::make($request->all(), $rules);

        if ($validation->fails()) {
            return $validation->errors();
        } else {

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


    function deleteStudent($id)
    {
        // return $id;
        $student = Student::destroy($id);
        if ($student) {
            return ['result' => "student record deleted"];
        } else {
            return ['result' => "student record not deleted"];
        }
    }
}
