<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Submission;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // Display admin dashboard with overall system statistics
    public function dashboard()
    {
        // Count total supervisors and students
        $supervisors = User::where('role', 'supervisor')->count();
        $students = User::where('role', 'student')->count();

        // Count all submissions and by their respective status
        $submissions = Submission::count();
        $approvedSubmissions = Submission::where('status', 'approved')->count();
        $rejectedSubmissions = Submission::where('status', 'rejected')->count();
        $pendingSubmissions  = Submission::where('status', 'pending')->count();
        $revisionSubmissions = Submission::where('status', 'needs_revision')->count();

        // Return dashboard view with all counted data
        return view('admin.dashboard', compact(
            'supervisors',
            'students', 
            'submissions', 
            'approvedSubmissions',
            'rejectedSubmissions',
            'pendingSubmissions',
            'revisionSubmissions'
        ));
    }

    // Display report list of all submissions with their related student and supervisor
    public function reports()
    {
        // Fetch all submissions including related student and supervisor details
        $submissions = \App\Models\Submission::with('student', 'supervisor')->get();

        // Return reports view with complete submission data
        return view('admin.reports', compact('submissions'));
    }

    // Download individual submission report as PDF
    public function downloadReport($id)
    {
        // Find submission record with relations, or fail if not found
        $submission = Submission::with(['student', 'supervisor'])->findOrFail($id);

        // Load the report view and generate a PDF version
        $pdf = Pdf::loadView('admin.pdf.report', compact('submission'));

        // Trigger download with dynamic file name
        return $pdf->download('submission_report_' . $submission->id . '.pdf');
    }
}
