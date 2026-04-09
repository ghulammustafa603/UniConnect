<?php

namespace App\Mail;

use App\Models\Post;
use App\Models\Reply;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ForumReplyNotification extends Mailable
{
    use Queueable, SerializesModels;

    public Post $post;
    public User $replier;
    public string $replyMessage;

    /**
     * Create a new message instance.
     * Synchronous — no ShouldQueue for instant demo feedback.
     */
    public function __construct(Post $post, User $replier, string $replyMessage)
    {
        $this->post = $post;
        $this->replier = $replier;
        $this->replyMessage = $replyMessage;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '💬 New Reply on Your Post — UniConnect Forum',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.forum_reply',
        );
    }
}
