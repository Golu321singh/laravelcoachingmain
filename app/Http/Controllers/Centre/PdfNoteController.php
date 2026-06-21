<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\CenterCourse;
use App\Models\Course;
use App\Models\Student;
use App\Models\CategoryStudent;
use Illuminate\Support\Facades\Auth;

class PdfNoteController extends Controller
{
    public function index()
    {
        $centerId = Auth::guard('centre')->id();

        $courses = CenterCourse::with('course')
            ->where('center_id', $centerId)
            ->get();

        $notes = Category::where('center_id', $centerId)
            ->orWhereRaw("FIND_IN_SET(?, admin_ids)", [$centerId])
            ->latest()
            ->get();

        $students = Student::where('uid', $centerId)
            ->orderBy('name')
            ->get();

        return view('centre.pdf-notes.index', compact(
            'courses',
            'notes',
            'students'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'courseid' => 'required',
            'type' => 'required',
            'element' => 'required|mimes:pdf|max:10240'
        ]);

        $filePath = null;

        if ($request->hasFile('element')) {
            $filePath = $request->file('element')
                ->store('pdf-notes', 'public');
        }

        Category::create([
            'file' => $filePath,
            'text' => $request->type,
            'courseid' => $request->courseid,
            'center_id' => Auth::guard('centre')->id(),
        ]);

        return back()->with('success', 'PDF uploaded successfully.');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();

        return back()->with('success', 'PDF deleted successfully.');
    }

    public function assignStudents(Request $request)
    {
        $studentIds = implode(',', $request->arr_student_ids ?? []);

        CategoryStudent::updateOrCreate(
            [
                'admin_id' => Auth::guard('centre')->id(),
                'category2_id' => $request->id,
            ],
            [
                'student_ids' => $studentIds
            ]
        );

        return back()->with('success', 'Students assigned successfully.');
    }
}
