<?php

namespace App\Http\Controllers;

use App\Services\PlantDiagnosisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DiagnosisController extends Controller
{
    /**
     * Show the diagnosis form
     */
    public function index()
    {
        return view('diagnosis.index');
    }

    /**
     * Handle the diagnosis request
     */
    public function analyze(Request $request, PlantDiagnosisService $diagnosisService)
    {
        $request->validate([
            'image' => 'nullable|image|max:10240', // Max 10MB
            'description' => 'nullable|string|max:1000',
        ]);

        if (!$request->hasFile('image') && empty($request->input('description'))) {
            return back()->with('error', 'Veuillez fournir une image ou une description de votre plante.');
        }

        try {
            $base64Image = null;
            $mimeType = 'image/jpeg';

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $base64Image = base64_encode(file_get_contents($file->path()));
                $mimeType = $file->getMimeType();
            }

            $description = $request->input('description', '');

            // Call the AI Service
            $result = $diagnosisService->analyze($description, $base64Image, $mimeType);

            return view('diagnosis.result', compact('result'));

        } catch (\Exception $e) {
            Log::error('Diagnosis Error: ' . $e->getMessage());
            return back()->with('error', 'Le diagnostic est indisponible pour le moment. Veuillez réessayer plus tard.');
        }
    }
}
