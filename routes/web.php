<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\NotificationController;

/* ---------- AUTH ---------- */
// Login page display
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Login form submit
Route::post('/login', [AuthController::class, 'login']);

// Logout route
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/* ---------- ADMIN (role:admin) ---------- */
// All admin routes protected by 'auth' + 'role:admin' middleware
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    // Admin dashboard
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Student management CRUD routes
    Route::resource('student', StudentController::class)->except(['show']);

    // Supervisor management CRUD routes
    Route::resource('supervisors', SupervisorController::class)->except(['show']);

    // Reports list view
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');

    // Report download route
    Route::get('/reports/download/{id}', [AdminController::class, 'downloadReport'])->name('reports.download');
});


/* ---------- STUDENT (role:student) ---------- */
// All student routes protected by 'auth' + 'role:student' middleware
Route::prefix('student')->name('student.')->middleware(['auth', 'role:student'])->group(function () {

    // Student dashboard
    Route::get('dashboard', [StudentController::class, 'dashboard'])->name('dashboard');

    // Research submissions CRUD routes
    Route::resource('submissions', SubmissionController::class);
    
    // Submission Search bar
    Route::get('search-submissions', [SubmissionController::class, 'search'])
    ->name('search.submissions');

});


/* ---------- SUPERVISOR (role:supervisor) ---------- */
// All supervisor routes protected by 'auth' + 'role:supervisor' middleware
Route::prefix('supervisor')->name('supervisor.')->middleware(['auth', 'role:supervisor'])->group(function () {

    // Supervisor dashboard
    Route::get('dashboard', [SupervisorController::class, 'dashboard'])->name('dashboard');

    // List of students assigned to this supervisor
    Route::get('students', [SupervisorController::class, 'students'])->name('students');

    // List of student submissions for review
    Route::get('submissions', [SupervisorController::class, 'submissions'])->name('submissions.index');

    // Review page for a specific submission
    Route::get('submissions/{submission}/review', [SupervisorController::class, 'review'])->name('submissions.review');

    // Update review status/comments
    Route::put('submissions/{submission}/review', [SupervisorController::class, 'updateReview'])->name('submissions.update');

    // Supervisor-specific notifications list
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');

    // Mark a single notification as read
    Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Mark all notifications as read
    Route::post('notifications/mark-all', [NotificationController::class, 'markAll'])->name('notifications.markAll');
});


// ---------- NOTIFICATIONS (for bell icon - all authenticated users) ----------
Route::middleware('auth')->group(function () {

    // Get unread notification count
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unreadCount');

    // Get latest few notifications for dropdown
    Route::get('/notifications/latest', [NotificationController::class, 'latest'])->name('notifications.latest');

    // Mark a notification as read
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Mark all notifications as read
    Route::post('/notifications/mark-all', [NotificationController::class, 'markAll'])->name('notifications.markAll');
});
