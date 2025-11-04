<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use League\CommonMark\Extension\Attributes\Node\Attributes;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //get all records
        $student = Student::get();
        return response()->json(data: ["status" => "success", "data" => $student], status: 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //create new records
        //validator
        $validator = Validator::make(data: $request->all(), rules: [
            'name' => 'required',
            'email' => 'required|unique:students,email|email',
            'gender' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(data: [
                'status' => 'fail',
                'message' => $validator->errors()
            ], status: 400);
        }
        $data = $request->all();
        $resp = Student::create($data);
        return response()->json(data: $resp, status: 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $studentById = Student::find($id);
        return response()->json(data: [
            "data" => $studentById,
            "email" => $studentById->email
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //validate
        $validator = Validator::make(data: $request->all(), rules: [
            "email" => "email"
        ]);
        if ($validator->fails())
            return response()->json(data: ["message" => "concac"], status: 400);
        $student = Student::find($id);
        if (!$student) {
            return response()->json(data: [
                "status" => "failed",
                "message" => "Student not found"
            ], status: 404);
        }
        $result = $student->update($request->all());
        return response()->json(data: [
            'status' => 'success',
            'message' => 'student updated',
            'data' => $result
        ], status: 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);
        if (!$student)
            return response()->json(data: ['message' => 'student not found'], status: 404);
        $student->delete();
        return response()->json(data: ["message" => "student deleted"], status: 200);
    }
}
