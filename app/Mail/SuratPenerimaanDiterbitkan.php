<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SuratPenerimaanDiterbitkan extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $namaPeserta,
        public string $nomorSurat,
        public string $tanggalTerbit,
        public string $urlSurat,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Surat Penerimaan Magang Telah Diterbitkan',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.surat-penerimaan-diterbitkan',
            with: [
                'namaPeserta' => $this->namaPeserta,
                'nomorSurat' => $this->nomorSurat,
                'tanggalTerbit' => $this->tanggalTerbit,
                'urlSurat' => $this->urlSurat,
            ],
        );
    }
}
