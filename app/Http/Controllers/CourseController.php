<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function all()
    {
        $allData = Course::all();

        return response()->json([
            'message' => 'berhasil melihat semua course',
            'course' => $allData,
            'status' => true,
        ]);
    }
    public function create(CreateCourseRequest $request)
    {
        $data = $request->validated();

        $course = Course::insert($data);

        return response()->json([
            'message' => 'berhasil menambahkan',
            'status' => true,
            'data' => $course,
        ]);
    }

    public function edit(CreateCourseRequest $request, $id)
    {
        $data = $request->validated();

        $course = Course::where('id', $id)->update($data);

        return response()->json([
            'message' => 'edit berhasil',
            'status' => true,
            'course' => $course,
        ]);
    }
}
