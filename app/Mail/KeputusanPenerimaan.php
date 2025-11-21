<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class KeputusanPenerimaan extends Mailable
{
    use Queueable, SerializesModels;

    public $pendaftar;
    public $status;

    public function __construct($pendaftar, $status)
    {
        $this->pendaftar = $pendaftar;
        $this->status = $status;
    }

    public function build()
    {
        $subject = $this->status == 'diterima' 
            ? 'Selamat! Anda Diterima di SMK Bakti Nusantara 666' 
            : 'Pemberitahuan Hasil Seleksi PPDB';

        return $this->subject($subject)
                    ->view('emails.keputusan-penerimaan');
    }
}