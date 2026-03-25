<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Submission;

class NewSubmissionNotification extends Notification
{
    use Queueable;

    protected $submission;

    // Set submission data
    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }

    // Notification channel (database only)
    public function via($notifiable)
    {
        return ['database'];
    }

    // Data stored in notifications table
    public function toArray($notifiable)
    {
        return [
            'title'   => 'New Submission Received',
            'message' => 'Student "' . $this->submission->student->name . '" submitted a new research titled "' . $this->submission->title . '".',
            'submission_id' => $this->submission->id,
            'student' => $this->submission->student->name ?? 'Unknown Student',
        ];
    }
}
