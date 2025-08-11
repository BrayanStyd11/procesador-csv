<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Jobs\ProcessImportJobClients;

class ClientsController extends Controller
{
    public function uploadCsvClients(Request $request){
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt'
        ]);

        try {
            $filePath = $request->file('csv')->store('csvFiles');
            
            ProcessImportJobClients::dispatch($filePath);

            return response()->json(['msj' => 'Archivo de clientes subido y procesando'],200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
