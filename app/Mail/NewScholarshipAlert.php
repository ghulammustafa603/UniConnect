<?php

namespace App\Mail;

use App\Models\Scholarship;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewScholarshipAlert extends Mailable
{
    use Queueable, SerializesModels;

    public Scholarship $scholarship;
    public string $studentName;

    /**
     * Create a new message instance.
     * Synchronous — no ShouldQueue for instant demo feedback.
     */
    public function __construct(Scholarship $scholarship, string $studentName)
    {
        $this->scholarship = $scholarship;
        $this->studentName = $studentName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎓 New Scholarship Opportunity — UniConnect',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.new_scholarship',
        );
    }
}
