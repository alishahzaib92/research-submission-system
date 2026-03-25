<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Submission;

class AdminSubmissionNotification extends Notification
{
    use Queueable;

    protected $submission;
    protected $type;

    // Set submission and type (new or review)
    public function __construct(Submission $submission, $type = 'new_submission')
    {
        $this->submission = $submission;
        $this->type = $type;
    }

    // Notification channel (database only)
    public function via($notifiable)
    {
        return ['database'];
    }

    // Notification data stored in DB
    public function toArray($notifiable)
    {
        if ($this->type === 'new_submission') {
            $msg = 'New submission "' . $this->submission->title . '" has been uploaded by student ' . $this->submission->student->name;
        } else {
            $msg = 'Supervisor ' . $this->submission->supervisor->name . ' reviewed submission "' . $this->submission->title . '"';
        }

        return [
            'title' => 'Admin Notification',
            'message' => $msg,
            'submission_id' => $this->submission->id,
        ];
    }
}
