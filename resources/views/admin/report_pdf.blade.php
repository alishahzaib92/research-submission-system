<!DOCTYPE html>
<html>
<head>
    <title>Submission Report</title>
    <style>
        /* Basic page styling */
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
        }

        /* Heading centered */
        h2 { 
            text-align: center; 
        }

        /* Table layout */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }

        /* Table cell borders and spacing */
        th, td { 
            border: 1px solid #000; 
            padding: 6px; 
            text-align: left; 
        }
    </style>
</head>
<body>
    <h2>Submission Report</h2>

    {{-- Display student name --}}
    <p><strong>Student:</strong> {{ $submission->student->name ?? 'N/A' }}</p>

    {{-- Display supervisor name --}}
    <p><strong>Supervisor:</strong> {{ $submission->supervisor->name ?? 'N/A' }}</p>

    {{-- Display research title --}}
    <p><strong>Title:</strong> {{ $submission->title }}</p>

    {{-- Display current status --}}
    <p><strong>Status:</strong> {{ ucfirst($submission->status) }}</p>

    {{-- Display comments if available --}}
    <p><strong>Comments:</strong> {{ $submission->comments ?? 'No comments' }}</p>
</body>
</html>
