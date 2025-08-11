<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Jobs\ProcessCSVJob;

class CsvController extends Controller
{
    public function upload(Request $request){
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt'
        ]);

        try {
            $filePath = $request->file('csv')->store('csvFiles');
            
            ProcessCSVJob::dispatch($filePath);

            return response()->json(['msj'=>'Archivo subido y en proceso'],200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
