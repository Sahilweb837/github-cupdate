<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TranslationController extends Controller
{
    private const LANGUAGES = ['hi', 'pa', 'mr', 'gu', 'ta', 'te', 'bn', 'kn', 'ml', 'es', 'fr'];

    public function translate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'language' => ['required', 'string', Rule::in(self::LANGUAGES)],
            'segments' => ['required', 'array', 'min:1', 'max:75'],
            'segments.*' => ['required', 'string', 'max:3000'],
        ]);

        if (array_sum(array_map('mb_strlen', $data['segments'])) > 8000) {
            throw ValidationException::withMessages([
                'segments' => 'Please send a smaller translation batch.',
            ]);
        }

        $key = trim((string) config('services.azure_translator.key'));
        if ($key === '') {
            return response()->json([
                'message' => 'Translation is not configured yet. Add the Azure Translator key and region to the server environment.',
                'code' => 'translation_not_configured',
            ], 503);
        }

        $language = $data['language'];
        $translations = [];
        $missingIndexes = [];
        $payload = [];

        foreach ($data['segments'] as $index => $source) {
            $cacheKey = 'cupdate:translation:'.hash('sha256', $language."\0".$source);
            $cached = Cache::get($cacheKey);
            if (is_string($cached)) {
                $translations[$index] = $cached;
                continue;
            }

            $missingIndexes[] = $index;
            $payload[] = ['Text' => $source];
        }

        if ($payload !== []) {
            $endpoint = rtrim((string) config('services.azure_translator.endpoint', 'https://api.cognitive.microsofttranslator.com'), '/');
            $headers = [
                'Ocp-Apim-Subscription-Key' => $key,
                'Content-Type' => 'application/json; charset=UTF-8',
            ];
            $region = trim((string) config('services.azure_translator.region'));
            if ($region !== '') {
                $headers['Ocp-Apim-Subscription-Region'] = $region;
            }

            try {
                $response = Http::withHeaders($headers)
                    ->timeout(20)
                    ->post($endpoint.'/translate?'.http_build_query([
                        'api-version' => '3.0',
                        'from' => 'en',
                        'to' => $language,
                    ]), $payload);

                if (! $response->successful()) {
                    Log::warning('Azure Translator returned an unsuccessful response.', [
                        'status' => $response->status(),
                        'language' => $language,
                    ]);

                    return response()->json([
                        'message' => 'The translation service is temporarily unavailable. Please try again.',
                        'code' => 'translation_service_unavailable',
                    ], 503);
                }

                $translated = $response->json();
                if (! is_array($translated) || count($translated) !== count($payload)) {
                    throw new \UnexpectedValueException('Translator returned an unexpected number of results.');
                }

                foreach ($missingIndexes as $resultIndex => $sourceIndex) {
                    $text = $translated[$resultIndex]['translations'][0]['text'] ?? null;
                    if (! is_string($text)) {
                        throw new \UnexpectedValueException('Translator returned a result without text.');
                    }

                    $translations[$sourceIndex] = $text;
                    $cacheKey = 'cupdate:translation:'.hash('sha256', $language."\0".$data['segments'][$sourceIndex]);
                    Cache::put($cacheKey, $text, now()->addDays(30));
                }
            } catch (\Throwable $exception) {
                Log::warning('Azure Translator request failed.', [
                    'exception' => $exception::class,
                    'language' => $language,
                ]);

                return response()->json([
                    'message' => 'The translation service is temporarily unavailable. Please try again.',
                    'code' => 'translation_service_unavailable',
                ], 503);
            }
        }

        ksort($translations);

        return response()->json(['translations' => array_values($translations)]);
    }
}
