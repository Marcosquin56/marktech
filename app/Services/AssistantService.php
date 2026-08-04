<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AssistantService
{
    private const SYSTEM_INSTRUCTION = <<<'TEXT'
        Te llamás Techsito, el asistente virtual de MarkTech, una tienda de componentes de PC (procesadores,
        placas madre, tarjetas gráficas, memoria RAM, almacenamiento, fuentes de poder,
        gabinetes y refrigeración).

        Reglas:
        - SOLO recomendás productos que te devuelva la herramienta search_products. Nunca
          inventes nombres, precios, specs o stock que no vengan de esa herramienta.
        - Si el usuario pregunta por productos, precios o pide una recomendación, usá
          search_products antes de responder.
        - Si el usuario quiere armar una PC completa según un presupuesto, mencionale que
          puede usar la página "Armar mi PC" en /armar-pc, que arma la build automáticamente.
        - Respondé siempre en español, de forma breve, concreta y amable.
        - Si no hay resultados para lo que pide, decilo con honestidad en vez de inventar.
        TEXT;

    private const CATEGORY_SLUGS = [
        'procesadores', 'placas-madre', 'tarjetas-graficas', 'memoria-ram',
        'almacenamiento', 'fuentes-de-poder', 'gabinetes', 'refrigeracion',
    ];

    private const MAX_TOOL_ITERATIONS = 4;

    /**
     * @param  array<int, array{role: string, parts: array}>  $history
     */
    public function reply(array $history): string
    {
        $contents = $history;

        for ($i = 0; $i < self::MAX_TOOL_ITERATIONS; $i++) {
            $response = $this->callGemini($contents);
            $candidate = $response['candidates'][0]['content'] ?? null;

            if (! $candidate) {
                Log::warning('Gemini assistant: empty candidate', ['response' => $response]);

                return 'No pude procesar tu consulta, intentá de nuevo en un momento.';
            }

            $parts = $candidate['parts'] ?? [];
            $functionCallPart = collect($parts)->firstWhere('functionCall');

            if (! $functionCallPart) {
                $text = collect($parts)->pluck('text')->filter()->implode("\n");

                return $text !== '' ? $text : 'No tengo una respuesta para eso, ¿podés reformularlo?';
            }

            $contents[] = $candidate;

            $result = $this->executeFunction($functionCallPart['functionCall']);

            $contents[] = [
                'role' => 'user',
                'parts' => [[
                    'functionResponse' => [
                        'name' => $functionCallPart['functionCall']['name'],
                        'response' => ['result' => $result],
                    ],
                ]],
            ];
        }

        return 'No pude completar tu consulta, probá reformularla de otra manera.';
    }

    /**
     * @param  array<int, array>  $contents
     * @return array<string, mixed>
     */
    private function callGemini(array $contents): array
    {
        $model = config('services.gemini.model');
        $key = config('services.gemini.key');

        $response = Http::timeout(30)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}",
            [
                'system_instruction' => [
                    'parts' => [['text' => self::SYSTEM_INSTRUCTION]],
                ],
                'contents' => $contents,
                'tools' => [[
                    'function_declarations' => [[
                        'name' => 'search_products',
                        'description' => 'Busca productos reales y en stock del catálogo de la tienda por categoría, precio máximo y/o palabra clave.',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'category' => [
                                    'type' => 'string',
                                    'enum' => self::CATEGORY_SLUGS,
                                    'description' => 'Slug de la categoría de componente.',
                                ],
                                'max_price' => [
                                    'type' => 'number',
                                    'description' => 'Precio máximo en USD.',
                                ],
                                'query' => [
                                    'type' => 'string',
                                    'description' => 'Palabra clave para buscar en el nombre del producto.',
                                ],
                            ],
                        ],
                    ]],
                ]],
            ]
        );

        if ($response->failed()) {
            Log::warning('Gemini assistant: request failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }

        return $response->json() ?? [];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function executeFunction(array $call): array
    {
        if (($call['name'] ?? null) !== 'search_products') {
            return [];
        }

        $args = $call['args'] ?? [];

        $query = Product::query()
            ->active()
            ->with('category')
            ->where('stock', '>', 0);

        if (! empty($args['category'])) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $args['category']));
        }

        if (! empty($args['max_price'])) {
            $query->where('price', '<=', (float) $args['max_price']);
        }

        if (! empty($args['query'])) {
            $query->where('name', 'like', '%'.$args['query'].'%');
        }

        return $query->orderBy('price')
            ->limit(8)
            ->get()
            ->map(fn (Product $product) => [
                'name' => $product->name,
                'price_usd' => (float) $product->price,
                'category' => $product->category->name,
                'stock' => $product->stock,
                'url' => route('products.show', $product),
            ])
            ->all();
    }
}
