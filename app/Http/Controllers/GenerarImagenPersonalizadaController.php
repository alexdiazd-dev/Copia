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
        // Normaliza el nombre del campo para evitar problemas de codificación con "tamaño"
        $request->merge([
            'tamano' => $request->input('tamano') ?? $request->input('tamaño'),
        ]);

        $validated = $request->validate([
            'descripcion' => ['required', 'string', 'max:500'],
            'tamano' => ['required', 'string', 'max:100'],
            'sabor' => ['required', 'string', 'max:100'],
            'ocasion' => ['required', 'string', 'max:100'],
        ]);

        $prompt = sprintf(
            'Genera una imagen de una torta personalizada basada en la siguiente descripción: %s. El tamaño debe ser: %s. El sabor: %s. La ocasión: %s. Estilo realista, fotografía profesional de catálogo de pastelería, colores pastel, estética elegante, iluminación suave, presentación de panadería artesanal.',
            $validated['descripcion'],
            $validated['tamano'],
            $validated['sabor'],
            $validated['ocasion']
        );

        $apiKey = config('services.openai.key', env('OPENAI_API_KEY'));
        $org = config('services.openai.organization', env('OPENAI_ORG'));
        $imageModel = config('services.openai.image_model', env('OPENAI_IMAGE_MODEL', 'dall-e-3'));
        $size = config('services.openai.image_size', '1024x1024');

        if (!$apiKey) {
            return response()->json([
                'message' => 'Falta configurar OPENAI_API_KEY en el .env',
            ], 500);
        }

        $client = $org
            ? OpenAI::factory()->withApiKey($apiKey)->withOrganization($org)->make()
            : OpenAI::client($apiKey);

        $result = null;

        try {
            $result = $client->images()->create([
                'model' => $imageModel,
                'prompt' => $prompt,
                'size' => $size,
            ]);
        } catch (\Throwable $e) {
            // Si falla gpt-image-1 por verificación, reintenta con dall-e-3
            $msg = strtolower($e->getMessage());
            $needsFallback = str_contains($msg, 'verify') && str_contains($msg, 'organization');
            if ($imageModel === 'gpt-image-1' && $needsFallback) {
                try {
                    $result = $client->images()->create([
                        'model' => 'dall-e-3',
                        'prompt' => $prompt,
                        'size' => $size,
                    ]);
                } catch (\Throwable $fallbackError) {
                    return response()->json([
                        'message' => 'No se pudo generar la imagen (modelo alternativo).',
                        'error' => $fallbackError->getMessage(),
                    ], 500);
                }
            } else {
                return response()->json([
                    'message' => 'No se pudo generar la imagen.',
                    'error' => $e->getMessage(),
                ], 500);
            }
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
