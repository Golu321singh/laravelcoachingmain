<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function courses()
    {
        // Get All Courses
        $courses = Course::orderBy('id', 'DESC')
            ->paginate(10);

        return view('admin.course', compact('courses'));
    }

    public function storeCourse(Request $request)
    {
        // Validation
        $request->validate([
            'course_name' => 'required',
            'course_fees' => 'required',
            'marksheet_fees' => 'required',
            'certificate_fees' => 'required',
            'subject' => 'nullable',
        ]);

        // Insert Course
        Course::create([
            'course_name' => $request->course_name,
            'course_fees' => $request->course_fees,
            'marksheet_fees' => $request->marksheet_fees,
            'certificate_fees' => $request->certificate_fees,
            'subject' => $request->subject,

        ]);

        return redirect()->back()
            ->with('success', 'Course Added Successfully');
    }

    public function deleteCourse($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->back()
            ->with('success', 'Course Deleted Successfully');
    }
}
