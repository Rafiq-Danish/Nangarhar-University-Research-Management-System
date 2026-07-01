<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Research Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            margin: 40px;
            color: #000;
        }

        .header-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .center-title {
            text-align: center;
        }

        .logo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
        }

        .report-title {
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
            font-size: 18px;
            border-bottom: 2px solid #333;
            padding-bottom: 5px;
        }

        table.report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th, .report-table td {
            border: 1px solid #888;
            padding: 8px;
            text-align: center;
        }

        .report-table th {
            background-color: #f0f0f0;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-style: italic;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <!-- Research List -->
    @if(request('without_research') == "")
        <table>
            <thead>
                <tr style="background-color: #d9edf7; color: #31708f; font-weight: bold; text-align: center;">
                    <th style="border: 1px solid #999; padding: 8px;">Num</th>
                    <th style="border: 1px solid #999; padding: 8px;">Title</th>
                    <th style="border: 1px solid #999; padding: 8px;">Author(s)</th>
                    <th style="border: 1px solid #999; padding: 8px;">Designation</th>
                    <th style="border: 1px solid #999; padding: 8px;">Faculty</th>
                    <th style="border: 1px solid #999; padding: 8px;">Department</th>
                    <th style="border: 1px solid #999; padding: 8px;">Type</th>
                    <th style="border: 1px solid #999; padding: 8px;">Scope</th>
                    <th style="border: 1px solid #999; padding: 8px;">Publication Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($researches as $research)
                    {{-- @php
                        $faculty = '—';
                        $authors = [];
                        foreach ($research->authors as $author) {
                            if ($author->student_id && $author->student) {
                                $authors[] = $author->student->name;
                                $faculty = optional($author->student->department->faculty)->name ?? '—';
                            } elseif ($author->instructor_id && $author->instructor) {
                                $authors[] = $author->instructor->first_name . ' ' . $author->instructor->last_name;
                                $faculty = optional($author->instructor->department->faculty)->name ?? '—';
                            }
                        }
                    @endphp --}}
                    <tr style="text-align: center;">
                        <td style="border: 1px solid #ccc; padding: 6px; text-align:start">{{ $loop->iteration }}</td>
                        <td style="border: 1px solid #ccc; padding: 6px;">{{ $research->title }}</td>
                        <!-- authors -->
                        <td style="border: 1px solid #ccc; padding: 6px;">
                            @foreach($research->authors as $author)
                                @if($author->student_id && $author->student)
                                    {{ $author->student->name }},
                                    @php
                                        $faculty = optional($author->student->department->faculty)->name;
                                    @endphp
                                @endif

                                @if($author->instructor_id && $author->instructor)
                                    {{ $author->instructor->first_name }} {{ $author->instructor->last_name }},
                                    @php
                                        $faculty = optional($author->instructor->department->faculty)->name;
                                    @endphp
                                @endif
                            @endforeach
                        </td>
                        <!--Designation -->
                        <td>
                            @foreach($research->authors as $author)
                                @if($author->student_id && $author->student)
                                    Student,
                                @endif

                                @if($author->instructor_id && $author->instructor)
                                    {{ $author->instructor->designation->designation }},
                                @endif
                            @endforeach
                        </td>
                        <!-- faculty name -->
                        <td style="border: 1px solid #ccc; padding: 6px;">
                            @foreach($research->authors as $author)
                                @if($author->student_id && $author->student)
                                    {{ $author->student->department->faculty->name }},
                                @endif

                                @if($author->instructor_id && $author->instructor)
                                    {{ $author->instructor->department->faculty->name }},
                                @endif
                            @endforeach
                        </td>
                        <!-- Department -->
                        <td style="border: 1px solid #ccc; padding: 6px;">
                            @foreach($research->authors as $author)
                                @if($author->student_id && $author->student)
                                    {{ $author->student->department->name }},
                                @endif

                                @if($author->instructor_id && $author->instructor)
                                    {{ $author->instructor->department->name }},
                                @endif
                            @endforeach
                        </td>
                        <td style="border: 1px solid #ccc; padding: 6px;">{{ $research->type->type }}</td>
                        <td style="border: 1px solid #ccc; padding: 6px;">{{ $research->scope->name }}</td>
                        <td style="border: 1px solid #ccc; padding: 6px;">{{ str_replace('-', ' / ', substr($research->date, 0, 10)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <!-- Instructor without research -->
    @if(request('without_research') == 1)

        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Instructor Name</th>
                    <th>Designation</th>
                    <th>Qualification</th>
                    <th>Faculty</th>
                    <th>Department</th>
                    <th>Contact No</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @forelse($instructorsWithoutResearch as $key => $instructor)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $instructor->first_name }} {{ $instructor->last_name }}</td>
                        <td>{{ optional($instructor->designation)->designation ?? 'N/A' }}</td>
                        <td>{{ optional($instructor->qualification)->qualification ?? 'N/A' }}</td>
                        <td>{{ optional($instructor->faculty)->name ?? optional(optional($instructor->department)->faculty)->name ?? 'N/A' }}</td>
                        <td>{{ optional($instructor->department)->name ?? 'N/A' }}</td>
                        <td>{{ $instructor->contact  }}</td>
                        <td>{{ $instructor->user->email }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            All instructors have research in {{ request('date') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @endif






</body>
</html>


