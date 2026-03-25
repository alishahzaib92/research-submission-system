<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Research Submission Report</title>
    <style>
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            margin: 40px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header img {
            width: 80px;
            height: 80px;
            margin-bottom: 5px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 16px;
            color: #333;
        }
        h3 {
            text-align: center;
            margin-top: 20px;
            text-transform: uppercase;
            border-bottom: 1px solid #ccc;
            display: inline-block;
            padding-bottom: 3px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        td, th {
            border: 1px solid #000;
            padding: 8px;
        }
        th {
            background: #f2f2f2;
            text-align: left;
        }
        .footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    {{-- ===== Header Section ===== --}}
    <div class="header">
        <img src="{{ public_path('images/logo.png') }}" alt="University Logo" width="100" height="100">
        <h1>Virtual University of Pakistan</h1>
        <h2>Research Submission and Evaluation System By Bs160201948</h2>
    </div>

    {{-- ===== Report Title ===== --}}
    <h3>Submission Report</h3>

    {{-- ===== Report Table ===== --}}
    <table>
        <tr><th>Title</th><td>{{ $submission->title }}</td></tr>
        <tr><th>Student Name</th><td>{{ $submission->student->name ?? 'N/A' }}</td></tr>
        <tr><th>Supervisor Name</th><td>{{ $submission->supervisor->name ?? 'N/A' }}</td></tr>
        <tr><th>Status</th><td>{{ ucfirst($submission->status) }}</td></tr>
        <tr><th>Comments / Feedback</th><td>{{ $submission->comments ?? 'No Comments Provided' }}</td></tr>
        <tr><th>Submitted On</th><td>{{ $submission->created_at->format('d M, Y h:i A') }}</td></tr>
        <tr><th>Last Updated</th><td>{{ $submission->updated_at->format('d M, Y h:i A') }}</td></tr>
    </table>

    {{-- ===== Footer ===== --}}
    <div class="footer">
        Generated on {{ now()->format('d M, Y h:i A') }} by BS160201948 Research Submission & Evaluation System © Virtual University
    </div>
</body>
</html>
