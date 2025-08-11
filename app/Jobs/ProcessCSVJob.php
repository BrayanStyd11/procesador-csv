<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\LazyCollection;

use App\Models\User;
use App\Events\CsvProcessed;

class ProcessCSVJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public $path)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $fullPath = storage_path('app/'.$this->path);

        if (!file_exists($fullPath)) {
            \Log::error("Archivo CSV no encontrado: {$fullPath}");
            return;
        }

        LazyCollection::make(function()use($fullPath){
            $handle = fopen($fullPath,'r');
            
            fgetcsv($handle,0,';');

            while (($data = fgetcsv($handle,0,';')) !== false) {
                if (empty(array_filter($data))) {
                    continue;
                }

                yield $data;
            }

            fclose($handle);
        })
        ->chunk(200)
        ->each(function($chunk){
            $insertData = $chunk->map(function($data){
                return [
                    'name' => $data[0],
                    'email' => $data[1],
                    'phone' => $data[2] ?? null,
                    'password' => Hash::make($data[3]),
                ];
            })->toArray();

            User::insert($insertData);
        });

        event(new CsvProcessed('brayantriana22@gmail.com','Usuarios'));
    }
}
