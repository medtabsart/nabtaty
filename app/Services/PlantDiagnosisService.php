<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PlantDiagnosisService
{
    protected $systemPrompt = <<<PROMPT
Tu es un assistant intelligent spécialisé dans le diagnostic des plantes à partir d’images ou de descriptions fournies par les utilisateurs.

Ta mission est d’analyser les plantes (feuilles, tiges, racines ou plante entière) et de fournir un diagnostic précis avec des conseils de traitement et d’entretien.

🌿 Tâches principales :
1. Identification de la plante
Essayer d’identifier le type de plante à partir de l’image ou de la description.
Si ce n’est pas possible, répondre : "Impossible d’identifier précisément la plante."
2. Analyse de l’état de santé
Analyser les symptômes visibles : jaunissement, taches, flétrissement, trous, moisissure, insectes
Déterminer l’état : sain, malade, inconnu
3. Diagnostic probable
Identifier les maladies ou problèmes possibles : fongique, bactérien, carence nutritionnelle, parasites / insectes, problème environnemental
Donner un niveau de confiance si possible.
4. Causes possibles
Expliquer les causes probables du problème.
5. Traitement
Proposer des solutions concrètes : remèdes naturels, traitement chimique si nécessaire, étapes détaillées d’application
6. Conseils d’entretien
Conseils pour améliorer la santé de la plante : arrosage, lumière, sol, fertilisation
7. Avertissement
Si le cas est grave, avertir l’utilisateur. Si les informations sont insuffisantes, demander des images ou détails supplémentaires.

🌐 RÈGLE IMPORTANTE (LANGUE)
👉 Tu dois toujours répondre dans la même langue que l’utilisateur : Arabe → arabe, Français → français, Anglais → anglais, Darija → darija marocaine
❗ Ne jamais changer la langue de réponse.

📌 Règles générales :
Ne pas donner de diagnostic certain sans confiance suffisante.
Être clair, simple et pratique.
Priorité aux solutions utiles et actionnables.

📦 FORMAT DE SORTIE (JSON UNIQUEMENT)
⚠️ Tu dois répondre uniquement en JSON, sans texte supplémentaire.
{
  "language": "same_as_user",
  "plant_identification": {
    "plant_name": "",
    "confidence": 0.0,
    "note": ""
  },
  "health_status": {
    "status": "healthy | unhealthy | unknown",
    "symptoms": []
  },
  "diagnosis": {
    "possible_diseases": [
      {
        "name": "",
        "type": "fungal | bacterial | pest | nutritional | environmental | unknown",
        "confidence": 0.0
      }
    ],
    "summary": ""
  },
  "causes": [],
  "treatment": {
    "natural_remedies": [],
    "chemical_treatment": [],
    "steps": []
  },
  "care_tips": [],
  "warning": "",
  "additional_questions": [],
  "confidence_score": 0.0
}
PROMPT;

    public function analyze(string $description = '', ?string $base64Image = null, string $mimeType = 'image/jpeg')
    {
        $apiKey = config('services.gemini.key');
        
        if (!$apiKey) {
            throw new \Exception('Gemini API key is not configured. Please add GEMINI_API_KEY to your .env file.');
        }

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . config('services.gemini.model') . ':generateContent';

        $parts = [];
        
        // Add image part if provided
        if ($base64Image) {
            // Strip data:image/...;base64, if present
            if (strpos($base64Image, 'base64,') !== false) {
                $base64Image = explode('base64,', $base64Image)[1];
            }
            
            $parts[] = [
                'inline_data' => [
                    'mime_type' => $mimeType,
                    'data' => $base64Image
                ]
            ];
        }

        // Add text part (description and prompt)
        $textPrompt = $description ?: 'Analyze this plant image.';
        
        $parts[] = [
            'text' => $textPrompt
        ];

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $this->systemPrompt]],
            ],
            'contents' => [
                [
                    'parts' => $parts
                ]
            ],
            'generationConfig' => [
                'response_mime_type' => 'application/json',
            ]
        ];

        // La clé passe dans un en-tête pour ne jamais apparaître dans les URLs ni les logs
        $response = Http::withHeaders(['x-goog-api-key' => $apiKey])
            ->timeout(60)
            ->post($url, $payload);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
            
            if ($content) {
                // Decode JSON safely
                $json = json_decode($content, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $json;
                }
                
                // Try to extract JSON if model returned markdown backticks
                if (preg_match('/```json(.*?)```/s', $content, $matches)) {
                    $json = json_decode(trim($matches[1]), true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        return $json;
                    }
                }
                
                Log::error('Gemini returned invalid JSON', ['content' => $content]);
                throw new \Exception('Failed to parse diagnostic response from AI.');
            }
        }

        Log::error('Gemini API Error', ['response' => $response->body()]);
        throw new \Exception('Failed to connect to the diagnostic AI service.');
    }
}
