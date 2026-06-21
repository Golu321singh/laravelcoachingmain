<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Student;
use App\Models\Result;
use App\Models\Category;
use App\Models\CategoryStudent;



class StudentController extends Controller
{
    public function students()
    {
        $students = DB::table('students')
            ->where('uid', Auth::id())
            ->orderBy('stu_id', 'DESC')
            ->paginate(10);

        return view('centre.all-student', compact('students'));
    }
    public function StudentForm()
    {
        $courses = DB::table('center_courses')
            ->join('course', 'course.id', '=', 'center_courses.course_id')
            ->where('center_courses.center_id', Auth::id())
            ->select(
                'center_courses.*',
                'course.course_name'
            )
            ->get();

        $batches = DB::table('batch')
            ->where('uid', Auth::id())
            ->orderBy('batch_name', 'asc')
            ->get();

        return view('centre.students_form', compact('courses', 'batches'));
    }

    public function storeStudent(Request $request)
    {

        // dd($request->all());


        // $request->validate([

        //     'name' => 'required',
        //     'course' => 'required',
        //     'mobile' => 'required',

        //     'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        //     'id_pic' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        //     'eduproof' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        // ]);

        // DB::beginTransaction();

        $courseData = DB::table('center_courses')

            ->where('course_id', $request->course)

            ->where('center_id', Auth::id())

            ->first();

        // dd($courseData);

        if (!$courseData) {

            return back()->with(
                'error',
                'Course not found'
            );
        }

        $admin = DB::table('centres')

            ->where('id', Auth::id())

            ->first();
        // dd($admin);

        // FILE UPLOADS

        $image = null;
        $idPic = null;
        $eduProof = null;

        if ($request->hasFile('image')) {

            $image = $request
                ->file('image')
                ->store('upload', 'public');
        }

        if ($request->hasFile('id_pic')) {

            $idPic = $request
                ->file('id_pic')
                ->store('upload', 'public');
        }

        if ($request->hasFile('eduproof')) {

            $eduProof = $request
                ->file('eduproof')
                ->store('upload', 'public');
        }

        $course = DB::table('course')

            ->where('id', $courseData->course_id)

            ->first();


        // INSERT STUDENT

        $studentId = DB::table('students')

            ->insertGetId([

                'image' => $image,
                'id_pic' => $idPic,
                'eduproof' => $eduProof,

                'batch_id' => $request->batch_id,
                'name' => $request->name,
                'gender' => $request->gender,
                'guardian_type' => $request->guardian_type,
                'guardian' => $request->guardian,
                'qualification' => $request->qualification,
                'id_proof' => $request->id_proof,
                'id_number' => $request->id_number,
                'session' => $request->session_year,
                'mother' => $request->mother,
                'fname' => $request->father,
                'mobile' => $request->mobile,
                'discount' => $request->discount ?? 0,
                'dob' => $request->dob,
                'address' => $request->address,
                'remark' => $request->remark,
                'joining_date' => $request->joining_date,
                'res_type' => $request->res_type,
                'uid' => Auth::id(),
                'guardianmobile' => $request->guardianmobile,
                'mode' => 2,
                'course' => $request->course,
                'course_duration' => $request->course_start_date,
                'email' => $request->email,

                'admission_fees' => $admin->course_amount,

                'fees' => $courseData->new_fees,

                'certificate_fees' => $course->certificate_fees,

                'marksheet_fees' => $course->marksheet_fees,

                'subject' => $course->subject,


            ]);
        // dd($studentId);

        // WALLET ENTRY

        $walletAmount = $admin->cen_type == 'Franchise'
            ? $admin->course_amount
            : $admin->ref_amount;

        DB::table('wallet_new')->insert([

            'stu_id' => $studentId,

            'course_id' => $request->course,

            'amount' => $walletAmount,

            'uid' => Auth::id(),

            'payment_type' => 2,

            'cen_type' => $admin->cen_type,

            'subcenter' => $admin->subcenter ?? null,

            'isadmin' => $admin->isadmin,

            'status' => 0,

            'date' => now(),

        ]);
        // dd($studentId);

        // INSTALLMENT

        $inst = (int) $request->instalment;

        if ($inst > 0) {

            $newFees = $courseData->new_fees
                - ($request->discount ?? 0);

            $amount = $newFees / $inst;

            for ($i = 0; $i < $inst; $i++) {

                $newDate = Carbon::parse(
                    $request->joining_date
                )->addMonths($i);

                DB::table('instalment')->insert([

                    'date' => $newDate->format('Y-m-d'),

                    'amount' => $amount,

                    'cid' => Auth::id(),

                    'stu_id' => $studentId,


                ]);
                // dd($studentId);
            }
        }

        DB::commit();

        return redirect()

            ->route('centre.students')

            ->with(
                'success',
                'Student added successfully'
            );
    }

    public function StudentFormedit($id)
    {
        $student = Student::findOrFail($id);

        $courses = DB::table('center_courses')
            ->join('course', 'course.id', '=', 'center_courses.course_id')
            ->where('center_courses.center_id', Auth::id())
            ->select(
                'center_courses.*',
                'course.course_name'
            )
            ->get();

        $batches = DB::table('batch')
            ->where('uid', Auth::id())
            ->orderBy('batch_name', 'asc')
            ->get();

        return view('centre.students_form_edit', compact('student', 'courses', 'batches'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::where('stu_id', $id)->firstOrFail();

        // Photo Upload
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('students', 'public');
        } else {
            $image = $student->image;
        }

        // ID Proof Upload
        if ($request->hasFile('id_pic')) {
            $idPic = $request->file('id_pic')->store('students/idproof', 'public');
        } else {
            $idPic = $student->id_pic;
        }

        // Education Proof Upload
        if ($request->hasFile('eduproof')) {
            $eduProof = $request->file('eduproof')->store('students/education', 'public');
        } else {
            $eduProof = $student->eduproof;
        }

        $student->update([

            'image'             => $image,
            'id_pic'            => $idPic,
            'eduproof'          => $eduProof,

            'name'              => $request->name,
            'pass'              => $request->pass,
            'mdpass'            => md5($request->pass),

            'fname'             => $request->fname,
            'mother'            => $request->mother,

            'mobile'            => $request->mobile,
            'guardianmobile'    => $request->guardianmobile,
            'email'             => $request->email,

            'dob'               => $request->dob,
            'address'           => $request->address,

            'gender'            => $request->gender,
            'guardian_type'     => $request->guardian_type,
            'guardian'          => $request->guardian,

            'qualification'     => $request->qualification,
            'session'           => $request->session_year,

            'id_proof'          => $request->id_proof,
            'id_number'         => $request->id_number,

            'joining_date'      => $request->joining_date,
            'issue'             => $request->issue,
            'course_start_date' => $request->course_start_date,

            'fees'              => $request->fees,
            'discount'          => $request->discount,

            'course'            => $request->course,
            'batch_id'          => $request->batch_id,
            'res_type'          => $request->res_type,

            'subject'           => $request->subject,
            'remark'            => $request->remark,

            'certificate_type'  => $request->certificate_type,

            'result'            => $request->result,
            'mode'              => 2,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Student updated successfully');
    }

    public function inactiveStudents()
    {
        $students = Student::with('courseData')
            ->where('status', 0)
            ->where('uid', Auth::id())
            ->orderBy('stu_id', 'DESC')
            ->get();

        return view('centre.in-active-student', compact('students'));
    }

    public function changeStatus(Request $request)
    {
        $student = Student::where('stu_id', $request->stu_id)
            ->where('uid', Auth::id())
            ->first();

        if (!$student) {
            return 'Student Not Found';
        }

        $student->status = $student->status == 1 ? 0 : 1;
        $student->save();

        return $student->status == 1 ? 'Active' : 'Inactive';
    }

    public function manualResult(Request $request)
    {
        $students = DB::table('students')
            ->where('uid', Auth::id())
            ->where('certificate', '!=', 2)
            ->orderBy('stu_id', 'DESC')
            ->get();

        $query = DB::table('result as r')
            ->join('students as s', 'r.sid', '=', 's.stu_id')
            ->where('r.cid', Auth::id());

        // SEARCH

        if ($request->search) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('s.name', 'like', "%{$search}%")
                    ->orWhere('s.stu_id', 'like', "%{$search}%");
            });
        }

        $results = $query
            ->select(
                'r.id',
                'r.sid',
                'r.semester',
                'r.date',
                's.name',
                's.image',
                's.stu_id',
                's.certificate',
                's.direct'
            )
            ->distinct()
            ->orderBy('r.id', 'DESC')
            ->get();

        // dd($students);

        return view(
            'centre.manual_result',
            compact('students', 'results')
        );
    }

    public function storeManualResult(Request $request)
    {
        $request->validate([

            'student' => 'required',
            'date' => 'required',
            'semester' => 'required',

        ]);


        $resultId = DB::table('result')->insertGetId([

            'sid' => $request->student,
            'semester' => $request->semester,
            'date' => $request->date,
            'cid' => Auth::id(),

        ]);

        for ($i = 1; $i <= $request->num; $i++) {

            if ($request->input('sub' . $i)) {

                DB::table('marks')->insert([

                    'subject' => $request->input('sub' . $i),

                    'got' => $request->input('marks' . $i),

                    'full' => $request->input('full' . $i),

                    'min_marks' => $request->input('min_marks' . $i),

                    'theory' => $request->input('theory' . $i),

                    'practical' => $request->input('practical' . $i),

                    'rid' => $resultId,

                ]);
            }
        }

        return redirect()
            ->route('centre.manual.result')
            ->with('success', 'Result Added Successfully');
    }

    public function deleteManualResult($id)
    {
        DB::table('result')->where('id', $id)->delete();

        DB::table('marks')->where('rid', $id)->delete();

        return redirect()
            ->back()
            ->with('success', 'Result Deleted Successfully');
    }

    public function viewResult($stu_id)
    {
        // CHECK STUDENT BELONGS TO CURRENT CENTRE
        $student = DB::table('students')
            ->where('stu_id', $stu_id)
            ->where('uid', Auth::id())
            ->first();

        if (!$student) {

            return redirect()
                ->back()
                ->with('error', 'Student not found');
        }

        // GET RESULT OF CURRENT CENTRE + CURRENT STUDENT

        $results = DB::table('result')
            ->where('sid', $stu_id)
            ->where('cid', Auth::id())
            ->select('id', 'sid', 'semester', 'date')->groupBy(
                'id',
                'sid',
                'semester',
                'date'
            )->orderBy('id', 'DESC')->get();

        return view('centre.view_result', compact('results', 'student'));
    }

    public function marksheet($stu_id, $sem, $rid)
    {
        $student = DB::table('students')
            ->where('stu_id', $stu_id)
            ->first();

        $center = DB::table('centres')
            ->where('id', $student->uid)
            ->first();

        $admin = DB::table('centres')
            ->where('id', $student->uid)
            ->first();

        $result = DB::table('result')
            ->where('sid', $stu_id)
            ->where('semester', $sem)
            ->first();

        $marks = DB::table('marks')
            ->where('rid', $rid)
            ->get();

        $course = DB::table('course')
            ->where('id', $student->course)
            ->first();

        return view('centre.marksheet', compact(
            'student',
            'center',
            'admin',
            'result',
            'marks',
            'course'
        ));
    }

    public function passedStudent(Request $request)
    {
        $centerId = Auth::guard('centre')->id();

        $query = Student::with('courseData')
            ->where('certificate', 2)
            ->where('status', 1)
            ->where('uid', $centerId);

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('dob', 'like', "%{$search}%")
                    ->orWhereRaw("CONCAT('SKI', stu_id) LIKE ?", ["%{$search}%"]);
            });
        }

        $students = $query->orderByDesc('stu_id')
            ->paginate(20)
            ->withQueryString();

        return view('centre.students_passout', compact('students'));
    }

    public function manualSemester($stu_id)
    {
        $results = Result::where('sid', $stu_id)
            ->select('id', 'sid', 'semester')
            ->groupBy('semester', 'id', 'sid')
            ->get();

        return view('centre.manual-semester', compact('results', 'stu_id'));
    }
}
