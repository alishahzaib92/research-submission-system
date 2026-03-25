<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Notifications\SubmissionSubmitted;
use App\Notifications\NewSubmissionNotification;
use App\Notifications\AdminSubmissionNotification;
use Illuminate\Support\Facades\Notification;

class SubmissionController extends Controller
{
    // Display all submissions (for student or admin)
    public function index()
    {
        // Students can see only their submissions, admins see all
        if (Auth::user()->role === 'student') {
            $submission = Submission::where('student_id', Auth::id())->get();
        } else {
            $submission = Submission::all();
        }

        return view('student.submissions.index', compact('submission'));
    }

    // Show form for creating a new submission
    public function create()
    {
        $student = auth()->user();

        // Fetch only the assigned supervisor for the logged-in student
        $supervisors = User::where('id', $student->supervisor_id)->get();

        return view('student.submissions.create', compact('supervisors'));
    }

    // Store a newly created submission in the database
    public function store(Request $request)
    {
        // Validate submission data
        $request->validate([
            'title'         => 'required|string|max:255',
            'abstract'      => 'required|string',
            'keywords'      => 'nullable|string',
            'supervisor_id' => 'required|exists:users,id',
            'file'          => 'required|mimes:pdf,doc,docx|max:5120',
        ], [
            'file.mimes' => 'Only PDF or DOC/DOCX files are allowed.',
            'file.max'   => 'File size must not exceed 5MB.',
        ]);

        // Store uploaded file in public storage
        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('submissions', 'public');
        }

        // Create submission record
        $submission = Submission::create([
            'student_id'    => Auth::id(),
            'supervisor_id' => $request->supervisor_id,
            'title'         => $request->title,
            'abstract'      => $request->abstract,
            'keywords'      => $request->keywords,
            'file_path'     => $filePath,
            'status'        => 'pending',

        ]);

        // Notify assigned supervisor
        $supervisor = User::find($submission->supervisor_id);
        if ($supervisor) {
            $supervisor->notify(new SubmissionSubmitted($submission));
        }

        // Notify all admins of the new submission
        $admins = User::where('role', 'admin')->get();
        if ($admins->count() > 0) {
            Notification::send($admins, new AdminSubmissionNotification($submission, 'new_submission'));
        }

        return redirect()->route('student.submissions.index')
                         ->with('success', 'Submission uploaded successfully!');
    }

    // Display a single submission’s details
    public function show($id)
    {
        $submission = Submission::findOrFail($id);

        // Restrict student access to their own submission
        if (Auth::user()->role === 'student' && $submission->student_id !== Auth::id()) {
            //abort(403);
        }

        return view('student.submissions.show', compact('submission'));
    }

    // Show edit form for an existing submission
    public function edit($id)
    {
        $submission = Submission::findOrFail($id);
        $supervisors = User::where('role', 'supervisor')->get();

        // Restrict unauthorized student access
        if (Auth::user()->role === 'student' && $submission->student_id !== Auth::id()) {
            //abort(403);
        }

        return view('student.submissions.edit', compact('submission', 'supervisors'));
    }

    // Update an existing submission record
    public function update(Request $request, $id)
    {
        $submission = Submission::findOrFail($id);

        // Validate updated data
        $request->validate([
            'title'         => 'required|string|max:255',
            'abstract'      => 'required|string',
            'keywords'      => 'nullable|string',
            'supervisor_id' => 'required|exists:users,id',
            'file'          => 'nullable|mimes:pdf,doc,docx|max:2048',
        ],  [
            'file.mimes' => 'Only PDF or DOC/DOCX files are allowed.',
            'file.max'   => 'File size must not exceed 5MB.',
        ]);

        // Prepare updated data
        $data = $request->only(['title', 'abstract', 'keywords', 'supervisor_id']);

        // Replace file if a new one is uploaded
        if ($request->hasFile('file')) {
            if ($submission->file_path && Storage::disk('public')->exists($submission->file_path)) {
                Storage::disk('public')->delete($submission->file_path);
            }
            $data['file_path'] = $request->file('file')->store('submissions', 'public');
        }

        // Update submission record
        $submission->update($data);

        return redirect()->route('student.submissions.index')
                         ->with('success', 'Submission updated successfully!');
    }

    // Delete a submission and its file
    public function destroy($id)
    {
        $submission = Submission::findOrFail($id);

        // Restrict deletion to authorized user
        if (Auth::user()->role === 'student' && $submission->student_id !== Auth::id()) {
            //abort(403);
        }

        // Delete file from storage if it exists
        if ($submission->file_path && Storage::disk('public')->exists($submission->file_path)) {
            Storage::disk('public')->delete($submission->file_path);
        }

        // Remove submission record
        $submission->delete();

        return redirect()->route('student.submissions.index')
                         ->with('success', 'Submission deleted successfully!');
    }

    // Submission Search
    public function search(Request $request)
    {
        $search = $request->input('search');

        $submissions = Submission::where('student_id', auth()->id())
            ->where(function($query) use ($search) {
                $query->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('status', 'LIKE', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.dashboard', compact('submissions', 'search'));
    }


}
