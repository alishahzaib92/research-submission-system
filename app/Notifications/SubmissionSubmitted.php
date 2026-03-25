<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Submission;
use Illuminate\Notifications\Messages\MailMessage;

class SubmissionSubmitted extends Notification
{
    use Queueable;

    public $submission;

    // Set submission instance
    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }

    // Use database channel for now
    public function via($notifiable)
    {
        return ['database'];
    }

    // Optional: email notification (currently unused)
    public function toMail($notifiable)
    {
        $url = route('supervisor.submissions.review', $this->submission->id);
        return (new MailMessage)
            ->subject('New submission assigned to you')
            ->line("A new submission has been uploaded by {$this->submission->student->name}.")
            ->action('Review Submission', $url);
    }

    // Data saved in notifications table
    public function toDatabase($notifiable)
    {
        return [
            'submission_id' => $this->submission->id,
            'title'         => $this->submission->title,
            'student'       => $this->submission->student->name ?? null,
            'message'       => "New submission: {$this->submission->title}",
            'url'           => route('supervisor.submissions.review', $this->submission->id),
        ];
    }
}
