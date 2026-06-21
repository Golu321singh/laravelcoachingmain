@extends('centre.master')

@section('content')
    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-body">

                    {{-- PRINT AREA START --}}
                    <div id="printableArea">

                        @php
                            $prefix = $element->prefix ?? '';
                            $regPrefix = $element->{'registration-prefix'} ?? '';
                        @endphp

                        {{-- MARKSHEET HEADER --}}
                        <div class="text-center mb-4">
                            <h2 style="text-decoration: underline;">MARKSHEET</h2>
                        </div>

                        {{-- TOP INFO --}}
                        <table width="100%">
                            <tr>
                                <td>
                                    <b>Roll No:</b>
                                    {{ $prefix . $student->stu_id }}
                                </td>

                                <td align="center">
                                    <img src="{{ asset('head_office/' . $center->company_logo) }}" width="80">
                                </td>

                                <td align="right">
                                    <b>Reg No:</b>
                                    {{ $regPrefix . $student->stu_id }}
                                </td>
                            </tr>
                        </table>

                        <hr>

                        {{-- STUDENT INFO --}}
                        <table width="100%" style="margin-top:10px;">
                            <tr>
                                <td width="70%">

                                    <p><b>Student Name:</b>
                                        {{ $student->gender == 2 ? 'Miss.' : 'Mr.' }}
                                        {{ $student->name }}
                                    </p>

                                    <p><b>Father Name:</b>
                                        {{ $student->guardian }}
                                    </p>

                                    <p><b>Course:</b>
                                        {{ $course->course_name }}
                                    </p>

                                    <p><b>Session:</b>
                                        {{ $student->session }}
                                    </p>

                                    <p><b>Institute:</b>
                                        {{ $center->center }}
                                    </p>

                                    <p><b>Address:</b>
                                        {{ $center->address }}
                                    </p>

                                </td>

                                <td align="right">
                                    <img src="{{ asset('center/' . $student->image) }}" width="100"
                                        style="border:1px solid #000;">
                                </td>
                            </tr>
                        </table>

                        <br>

                        {{-- MARKS TABLE --}}
                        <table width="100%" border="1" cellspacing="0" cellpadding="5">
                            <thead>
                                <tr style="background:#034c90;color:#fff;">
                                    <th>S.No</th>
                                    <th>Subject</th>
                                    <th>Theory</th>
                                    <th>Practical</th>
                                    <th>Min Marks</th>
                                    <th>Max Marks</th>
                                    <th>Obtained</th>
                                </tr>
                            </thead>

                            <tbody>

                                @php
                                    $i = 0;
                                    $t = 0;
                                    $p = 0;
                                    $mn = 0;
                                    $f = 0;
                                    $go = 0;
                                @endphp

                                @foreach ($marks as $m)
                                    @php $i++; @endphp

                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $m->subject }}</td>
                                        <td>{{ $m->theory }}</td>
                                        <td>{{ $m->practical }}</td>
                                        <td>{{ $m->min_marks }}</td>
                                        <td>{{ $m->full }}</td>
                                        <td>{{ $m->got }}</td>
                                    </tr>

                                    @php
                                        $t += $m->theory;
                                        $p += $m->practical;
                                        $mn += $m->min_marks;
                                        $f += $m->full;
                                        $go += $m->got;
                                    @endphp
                                @endforeach

                                {{-- TOTAL --}}
                                <tr>
                                    <td colspan="2"><b>Total</b></td>
                                    <td><b>{{ $t }}</b></td>
                                    <td><b>{{ $p }}</b></td>
                                    <td><b>{{ $mn }}</b></td>
                                    <td><b>{{ $f }}</b></td>
                                    <td><b>{{ $go }}</b></td>
                                </tr>

                                @php
                                    $percentage = $f > 0 ? round(($go / $f) * 100) : 0;
                                @endphp

                                <tr style="background:#034c90;color:#fff;">
                                    <td colspan="7">
                                        <b>Result:</b>
                                        Grand Total {{ $go }} out of {{ $f }}
                                        | Percentage: {{ $percentage }}%

                                        | Grade:
                                        @if ($percentage >= 85)
                                            A+
                                        @elseif($percentage >= 75)
                                            A
                                        @elseif($percentage >= 60)
                                            B
                                        @elseif($percentage >= 40)
                                            C
                                        @else
                                            F
                                        @endif
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                        <br>

                        {{-- PRINT BUTTON --}}
                        <button class="btn btn-primary" onclick="printDiv('printableArea')">
                            Print Marksheet
                        </button>

                    </div>
                    {{-- PRINT AREA END --}}

                </div>
            </div>

        </div>
    </section>

    <script>
        function printDiv(divName) {
            var content = document.getElementById(divName).innerHTML;
            var original = document.body.innerHTML;

            document.body.innerHTML = content;
            window.print();
            document.body.innerHTML = original;
        }
    </script>
@endsection
