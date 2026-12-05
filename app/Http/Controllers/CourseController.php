<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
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
}
