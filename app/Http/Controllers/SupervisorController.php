<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ReviewFeedbackNotification;
use App\Notifications\AdminSubmissionNotification;

class SupervisorController extends Controller
{
    /* =======================================================
       SUPERVISOR DASHBOARD
       Displays statistics and latest submissions.
    ======================================================= */
    public function dashboard()
    {
        $supervisor = auth()->user();

        // Count statistics for dashboard
        $totalStudents = User::where('supervisor_id', $supervisor->id)
                             ->where('role', 'student')
                             ->count();

        $totalSubmissions   = Submission::where('supervisor_id', $supervisor->id)->count();
        $pendingSubmissions = Submission::where('supervisor_id', $supervisor->id)
                                        ->where('status', 'pending')->count();
        $approvedSubmissions = Submission::where('supervisor_id', $supervisor->id)
                                         ->where('status', 'approved')->count();
        $rejectedSubmissions = Submission::where('supervisor_id', $supervisor->id)
                                         ->where('status', 'rejected')->count();

        // Latest 5 submissions
        $recentSubmissions = Submission::where('supervisor_id', $supervisor->id)
                                       ->with('student')
                                       ->latest()
                                       ->take(5)
                                       ->get();

        return view('supervisor.dashboard', compact(
            'totalStudents',
            'totalSubmissions',
            'pendingSubmissions',
            'approvedSubmissions',
            'rejectedSubmissions',
            'recentSubmissions'
        ));
    }


    /* =======================================================
       GENERAL / REGISTRATION (Admin Side)
    ======================================================= */

    // Display general home page
    public function home()
    {
        return view('home');
    }

    // Show supervisor registration form
    public function create()
    {
        return view('admin.supervisors.create');
    }

    // Store a new supervisor in database
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'affiliation'  => 'required|string|max:255',
            'expertise'    => 'required|array|min:1',
            'publications' => 'required|integer|min:1',
        ]);

        User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => bcrypt('password'), // Default password
            'role'         => 'supervisor',
            'affiliation'  => $request->affiliation,
            'expertise'    => implode(',', $request->expertise),
            'publications' => $request->publications,
        ]);

        return redirect()->route('admin.supervisors.index')
                         ->with('success', 'Supervisor registered successfully.');
    }


    /* =======================================================
       SUPERVISOR MANAGEMENT (Admin Side)
    ======================================================= */

    // List all supervisors
    public function index()
    {
        $supervisors = User::where('role', 'supervisor')->get();
        return view('admin.supervisors.index', compact('supervisors'));
    }

    // Show edit form for supervisor
    public function edit($id)
    {
        $supervisor = User::where('role', 'supervisor')->findOrFail($id);
        return view('admin.supervisors.edit', compact('supervisor'));
    }

    // Update supervisor details
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $id,
            'affiliation'  => 'required|string|max:255',
            'expertise'    => 'nullable|array',
            'publications' => 'required|integer|min:1',
        ]);

        $supervisor = User::where('role', 'supervisor')->findOrFail($id);

        $supervisor->name         = $request->name;
        $supervisor->email        = $request->email;
        $supervisor->affiliation  = $request->affiliation;
        $supervisor->expertise    = $request->has('expertise') ? implode(',', $request->expertise) : '';
        $supervisor->publications = $request->publications;
        $supervisor->save();

        return redirect()->route('admin.supervisors.index')
                         ->with('success', 'Supervisor updated successfully.');
    }

    // Delete supervisor safely (only if no students assigned)
    public function destroy($id)
    {
        $supervisor = User::where('role', 'supervisor')->findOrFail($id);

        // Check assigned students
        $assignedStudents = User::where('role', 'student')
                                ->where('supervisor_id', $supervisor->id)
                                ->exists();

        if ($assignedStudents) {
            return redirect()->back()
                             ->with('error', 'Cannot delete this supervisor because some students are assigned to them.');
        }

        $supervisor->delete();

        return redirect()->route('admin.supervisors.index')
                         ->with('success', 'Supervisor deleted successfully.');
    }


    /* =======================================================
       SUPERVISOR STUDENTS & SUBMISSIONS
    ======================================================= */

    // Show all students under logged-in supervisor
    public function students()
    {
        $students = Auth::user()->students ?? collect();
        return view('supervisor.students', compact('students'));
    }

    // Show all submissions assigned to logged-in supervisor
    public function submissions()
    {
        $supervisorId = Auth::id();
        $submissions = Submission::where('supervisor_id', $supervisorId)
                                 ->orderBy('created_at', 'desc')
                                 ->get();

        return view('supervisor.submissions.index', compact('submissions'));
    }


    /* =======================================================
       SUBMISSION REVIEW
    ======================================================= */

    // Display review form for a specific submission
    public function review($id)
    {
        $submission = Submission::findOrFail($id);

        // Ensure supervisor owns this submission
        if ($submission->supervisor_id !== Auth::id()) {
            abort(403);
        }

        return view('supervisor.submissions.review', compact('submission'));
    }

    // Update submission review status and comments
    public function updateReview(Request $request, $id)
    {
        $submission = Submission::findOrFail($id);

        if ($submission->supervisor_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'status'   => 'required|in:approved,rejected,needs_revision',
            'comments' => 'nullable|string|max:1000',
        ]);

        $submission->update([
            'status'   => (string) $request->status,
            'comments' => $request->comments,
        ]);

        // Notify student about review
        $student = $submission->student;
        $student->notify(new ReviewFeedbackNotification($submission));

        // Notify all admins about review completion
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new AdminSubmissionNotification($submission, 'review_done'));

        return redirect()->route('supervisor.submissions.index')
                         ->with('success', 'Review submitted successfully.');
    }
}
