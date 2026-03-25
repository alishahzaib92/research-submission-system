<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Submission;

class ReviewFeedbackNotification extends Notification
{
    use Queueable;

    protected $submission;

    // Set submission instance
    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }

    // Notification channel (DB only)
    public function via($notifiable)
    {
        return ['database'];
    }

    // Data saved in notifications table
    public function toArray($notifiable)
    {
        return [
            'title'   => 'Submission Review Update',
            'message' => 'Your submission "' . $this->submission->title . '" was marked as ' . ucfirst($this->submission->status) . ' by your supervisor.',
            'submission_id' => $this->submission->id,
            'supervisor' => $this->submission->supervisor->name ?? 'Supervisor',
        ];
    }
}
