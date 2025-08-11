<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\LazyCollection;

use App\Models\Clients;
use App\Events\CsvProcessed;

class ProcessImportJobClients implements ShouldQueue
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
            // Salta la cabecera, usualmente son los titulos de las columnas
            fgetcsv($handle,0,';');

            while (($data = fgetcsv($handle,0,';')) !== false) {
                if (empty(array_filter($data))) {
                    continue; // salta filas vacías
                }
                yield $data;
            }

            fclose($handle);
        })
        ->chunk(500) // Se procesan en bloques de 500 registros
        ->each(function($chunk){
            $insertData = $chunk->map(function($data){
                return [
                    'name' => $data[0],
                    'address' => $data[1],
                    'phone' => $data[2],
                    'total_products_selled' => $data[3],
                ];
            })->toArray();
            Clients::insert($insertData);
        });

        event(new CsvProcessed('brayantriana22@gmail.com','Clientes'));
    }
}
