<!DOCTYPE html>
<html>
<head>
    <title>ID Card Print</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            margin:20px;
        }

        .id-card-table td{
            vertical-align: top;
            font-size:11px;
            padding:2px;
        }

        .id-card{
            width:230px;
            float:left;
            position:relative;
            margin:0 10px 15px 0;
        }

        .id-bg{
            width:230px;
            display:block;
        }

        .id-content{
            position:absolute;
            top:0;
            left:0;
            width:100%;
            padding:5px 10px;
            box-sizing:border-box;
        }

        .clearfix{
            clear:both;
        }

        .print-btn{
            margin-top:30px;
            padding:10px 20px;
            background:#0d6efd;
            color:#fff;
            border:none;
            cursor:pointer;
            border-radius:4px;
            font-size:14px;
        }

        @media print{
            .print-section{
                display:none !important;
            }
        }

    </style>
</head>
<body>

<div id="printableArea">

    @foreach($students as $student)

        <div class="id-card">

            {{-- Background --}}
            <img src="{{ asset('uploads/id-card-bg.png') }}"
                 class="id-bg">

            <div class="id-content">

                <table width="100%">
                    <tr>
                        <td colspan="2" align="center">

                            <img src="{{ asset('head_office/'.$centre->image) }}"
                                 width="60">

                            <br>

                            <span style="font-size:12px;font-weight:bold;color:red;">
                                {{ $centre->center }}
                            </span>

                        </td>
                    </tr>

                    <tr>

                        <td width="110">

                            <img
                                src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(url('/certificate/login?roll='.$student->roll.'&dob='.$student->dob)) }}"
                                width="90">

                        </td>

                        <td align="right">

                            @if(!empty($student->image))
                                <img
                                    src="{{ asset('certificate/center/'.$student->image) }}"
                                    width="67"
                                    height="82">
                            @endif

                        </td>

                    </tr>
                </table>

                <table class="id-card-table" width="100%">

                    <tr>
                        <td width="60">Name :</td>
                        <td>{{ ucfirst($student->name) }}</td>
                    </tr>

                    <tr>
                        <td>Roll No :</td>
                        <td>{{ $student->stu_id }}</td>
                    </tr>

                    <tr>
                        <td>D.O.J :</td>
                        <td>{{ $student->joining_date }}</td>
                    </tr>

                    <tr>
                        <td>Phone :</td>
                        <td>{{ $student->mobile }}</td>
                    </tr>

                </table>

                <div style="text-align:center;margin-top:10px;">
                    <strong>
                        {{ $student->courseData->course_name ?? '' }}
                    </strong>
                </div>

                <div style="
                    text-align:center;
                    font-size:10px;
                    margin-top:10px;">
                    {{ $centre->address }}
                </div>

                <div style="
                    text-align:center;
                    font-size:10px;
                    font-weight:bold;">
                    www.skiitminstitute.com
                </div>

            </div>

        </div>

    @endforeach

</div>

<div class="clearfix"></div>

<div class="print-section">

    <button type="button"
            class="print-btn"
            onclick="window.print();">

        Print ID Cards

    </button>

</div>

</body>
</html>
