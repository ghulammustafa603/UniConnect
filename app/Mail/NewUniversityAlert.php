<?php

namespace App\Mail;

use App\Models\University;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewUniversityAlert extends Mailable
{
    use Queueable, SerializesModels;

    public University $university;
    public string $studentName;

    /**
     * Create a new message instance.
     * Synchronous — no ShouldQueue for instant demo feedback.
     */
    public function __construct(University $university, string $studentName)
    {
        $this->university = $university;
        $this->studentName = $studentName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🏫 New University Joined — UniConnect',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.new_university',
        );
    }
}
