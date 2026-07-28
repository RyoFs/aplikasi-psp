<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use PDF;
use App\Models\Daftar;

class PermohonanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Daftar $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // Generate PDF dari view
        $pdf = PDF::loadView('emails.permohonan_pdf', ['data' => $this->data]);

        return $this->from(config('mail.from.address'))
                    ->subject('Permohonan Baru')
                    ->view('emails.permohonan')
                    ->with('data', $this->data)
                    ->attachData($pdf->output(), 'Permohonan.pdf', [
                        'mime' => 'application/pdf',
                    ]);
    }
}
