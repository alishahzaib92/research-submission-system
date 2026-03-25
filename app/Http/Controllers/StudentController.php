<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    // Display student dashboard with submission statistics
    public function dashboard(Request $request)
    {
        $student = auth()->user();
        $search = $request->input('search');

        // Bottom Recent submissions (always latest 5) 
        $recentSubmissions = \App\Models\Submission::where('student_id', $student->id) 
        ->with('supervisor') 
        ->latest() 
        ->take(5) 
        ->get();

        // Top table submissions (searchable) 
        $submissions = collect(); // default empty

        if ($search) {
            $submissions = \App\Models\Submission::where('student_id', $student->id)
                            ->where('title', 'like', "%{$search}%")
                            ->get();
        }


        // Count different submission statuses for the logged-in student
        $totalSubmissions = \App\Models\Submission::where('student_id', $student->id)->count();
        $pendingSubmissions = \App\Models\Submission::where('student_id', $student->id)
                                ->where('status', 'pending')->count();
        $approvedSubmissions = \App\Models\Submission::where('student_id', $student->id)
                                ->where('status', 'approved')->count();
        $rejectedSubmissions = \App\Models\Submission::where('student_id', $student->id)
                                ->where('status', 'rejected')->count();


        // Return dashboard view with all data
        return view('student.dashboard', compact(
            'student',
            'submissions',
            'totalSubmissions',
            'pendingSubmissions',
            'approvedSubmissions',
            'rejectedSubmissions',
            'recentSubmissions',
            'search'
        ));
    }

    // Show form to create/register a new student (for admin)
    public function create()
    {
        // Fetch all supervisors for dropdown selection
        $supervisors = User::where('role', 'supervisor')->get();
        return view('admin.student.create', compact('supervisors'));
    }

    // Store a new student record in the database
    public function store(Request $request)
    {
        // Validate student input
        $request->validate([
            'name'        => 'required|string|min:3|max:30|regex:/^[a-zA-Z\s]+$/',
            'email'       => 'required|email|unique:users',
            'password'    => 'required|min:6|confirmed',
            'program'     => 'required|string',
            'department'  => 'required|string',
            'supervisor_id' => 'required|exists:users,id',
        ]);

        // Create a new student user
        User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'program'      => $request->program,
            'department'   => $request->department,
            'role'         => 'student',
            'supervisor_id'=> $request->supervisor_id,
        ]);

        return redirect()->route('admin.student.create')
            ->with('success', 'Student Registered Successfully!');
    }

    // Show student research submission form
    public function submitResearch()
    {
        return view('student.submit'); 
    }

    // Display list of all students (for admin panel)
    public function index()
    {
        $students = User::where('role', 'student')->get();
        return view('admin.student.index', compact('students'));
    }

    // Delete a student record
    public function destroy($id)
    {
        $student = User::findOrFail($id);  
        $student->delete();

        return redirect()->route('admin.student.index')->with('success', 'Student deleted successfully');
    }

    // Show edit form for an existing student
    public function edit($id)
    {
        $student = User::where('role', 'student')->findOrFail($id);
        $supervisors = User::where('role', 'supervisor')->get();

        return view('admin.student.edit', compact('student', 'supervisors'));
    }

    // Update existing student details
    public function update(Request $request, $id)
    {
        $student = User::findOrFail($id);

        // Validate input before updating
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,'.$student->id,
            'department' => 'required|string',
            'program'    => 'required|string',
            'supervisor_id' => 'nullable|exists:users,id',
        ]);

        // Perform update operation
        $student->update([
            'name'       => $request->name,
            'email'      => $request->email,
            'department' => $request->department,
            'program'    => $request->program,
            'supervisor_id' => $request->supervisor_id,
        ]);

        return redirect()->route('admin.student.index')->with('success', 'Student updated successfully!');
    }
}
