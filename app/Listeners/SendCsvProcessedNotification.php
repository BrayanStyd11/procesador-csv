<?php

namespace App\Listeners;

use App\Events\CsvProcessed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendCsvProcessedNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CsvProcessed $event): void
    {
        Mail::raw(
            'La importación de tu CSV de '.$event->section.' ha finalizado con éxito.',
            function ($message) use ($event) {
                $message->to($event->email)
                        ->subject('CSV procesado');
            }
        );
    }
}
