<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use OpenAI;

class GenerarImagenPersonalizadaController extends Controller
{
    public function __invoke(Request $request)
    {
        // Acepta tanto "tamaño" como "tamano" para compatibilidad con el formulario existente
        $request->merge([
            'tamaño' => $request->input('tamaño') ?? $request->input('tamano'),
        ]);

        $validated = $request->validate([
            'descripcion' => ['required', 'string', 'max:500'],
            'tamaño' => ['required', 'string', 'max:100'],
            'sabor' => ['required', 'string', 'max:100'],
            'ocasion' => ['required', 'string', 'max:100'],
        ]);

        $prompt = sprintf(
            'Genera una imagen de una torta personalizada basada en la siguiente descripción: %s. El tamaño debe ser: %s. El sabor: %s. La ocasión: %s. Estilo realista, fotografía profesional de catálogo de pastelería, colores pastel, estética elegante, iluminación suave, presentación de panadería artesanal.',
            $validated['descripcion'],
            $validated['tamaño'],
            $validated['sabor'],
            $validated['ocasion']
        );

        $apiKey = config('services.openai.key', env('OPENAI_API_KEY'));

        if (!$apiKey) {
            return response()->json([
                'message' => 'Falta configurar OPENAI_API_KEY en el .env',
            ], 500);
        }

        $client = OpenAI::client($apiKey);

        try {
            $result = $client->images()->create([
                'model' => 'gpt-image-1',
                'prompt' => $prompt,
                'size' => '1024x1024',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'No se pudo generar la imagen',
                'error' => $e->getMessage(),
            ], 500);
        }

        $imageUrl = $result->data[0]->url ?? null;
        $localPath = null;

        if ($imageUrl) {
            // Paso opcional: descargar y guardar en storage/app/public/productos_personalizados
            $response = Http::get($imageUrl);
            if ($response->successful()) {
                $fileName = 'productos_personalizados/' . uniqid('torta_', true) . '.png';
                Storage::disk('public')->put($fileName, $response->body());
                $localPath = Storage::url($fileName);
            }
        }

        return response()->json([
            'image_url' => $imageUrl,
            'local_path' => $localPath,
        ]);
    }
}
