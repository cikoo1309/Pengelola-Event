<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SurveyInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public const SURVEY_URL = 'https://docs.google.com/forms/d/e/1FAIpQLSdxXecv2lrS1jcDkow3wsUwcFmLnERXMGgIJkNW6zMerTmqBA/viewform';

    public string $surveyUrl = self::SURVEY_URL;

    public function __construct(
        public Registration $registration,
        public string $certificateUrl,
        public string $pdfFilename,
        public string $pdfContents,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Tautan survei dan e-sertifikat event '.$this->registration->event->title);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.survey-invitation');
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->pdfContents, $this->pdfFilename)
                ->withMime('application/pdf'),
        ];
    }
}
