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
            padding: 4px;
            /* text-align: center; */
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

    <table class="header-table">
        <tr>
            <td style="text-align: left; width: 25%;">
                <img src="{{ public_path('images/admin-picture.jpg') }}" alt="Left Logo" class="logo">
            </td>
            <td class="center-title" style="width: 50%;">
                <h3>Nangarhar University</h3>
                <h4>Research Department</h4>
            </td>
            <td style="text-align: right; width: 25%;">
                <img src="{{ public_path('images/admin-picture.jpg') }}" alt="Right Logo" class="logo">
            </td>
        </tr>
    </table>

    <h4 class="report-title">Research Report</h4>

    <table class="report-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author(s)</th>
                <th>Faculty</th>
                <th>Type</th>
                <th>Scope</th>
                <th>Publication Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($researches as $research)
                @php
                    $faculty = '—';
                    $authors = [];
                @endphp
                @foreach($research->authors as $author)
                    @if($author->student_id && $author->student)
                        @php
                            $authors[] = $author->student->name;
                            $faculty = optional($author->student->department->faculty)->name ?? '—';
                        @endphp
                    @elseif($author->instructor_id && $author->instructor)
                        @php
                            $authors[] = $author->instructor->first_name . ' ' . $author->instructor->last_name;
                            $faculty = optional($author->instructor->department->faculty)->name ?? '—';
                        @endphp
                    @endif
                @endforeach
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $research->title }}</td>
                    <td>{{ implode(', ', $authors) }}</td>
                    <td>{{ $faculty }}</td>
                    <td>{{ $research->type->type }}</td>
                    <td>{{ $research->scope->name }}</td>
                    <td>{{ str_replace('-', ' / ', substr($research->date, 0, 10)) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Report Generated on {{ now()->format('Y-m-d') }}
    </div>

</body>
</html>


