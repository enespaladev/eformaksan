<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InsanKaynaklariMail extends Mailable
{
    use Queueable, SerializesModels;

     /**
     * The data.
     *
     * @var array
     */
    public $filename;

    public $details;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details,$filename)
    {
        $this->details = $details;
        $this->filename = $filename;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('İş Başvurusu(eformaksan.com)')->view('frontend.email.InsanKaynaklariMail')->attach($this->filename);
    }
}
