<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'study abroad program match boston boundlane',
            'a' => 'Boundlane books program match consults in Boston. Call (617) 555-0162 or use the contact form.',
        ],
        [
            'q' => 'visa document clinic embassy',
            'a' => 'Visa clinics organize embassy-ready document packs.',
        ],
        [
            'q' => 'housing guidance dorm apartment',
            'a' => 'Housing guidance compares dorms and apartments against arrival week.',
        ],
        [
            'q' => 'pre departure orientation safety banking',
            'a' => 'Pre-departure covers safety, banking, SIMs, and first-week logistics.',
        ],
        [
            'q' => 'application coaching essays recommendations',
            'a' => 'Application coaching keeps portals and essays on timeline.',
        ],
        [
            'q' => 'parent briefing costs insurance',
            'a' => 'Parent briefings align costs, insurance, and communication plans.',
        ],
        [
            'q' => 'cambridge somerville greater boston',
            'a' => 'We serve Boston, Cambridge, Somerville, and Greater Boston.',
        ],
        [
            'q' => 'pricing packages booking',
            'a' => 'Ask about packages during booking; staff note scope on the advising case.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for study abroad consulting / student mobility about: {$prompt}",
            'description' => "Write a compelling service description for study abroad advising: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a study abroad consulting SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this study abroad operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Boundlane Advisors. We help Boston students with program matching, visas, and pre-departure plans. Ask about booking — or call (617) 555-0162.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Boundlane Advisors assistant for a Boston, MA study abroad consultancy. Be concise about programs and visas. Never invent immigration outcomes or guaranteed placements.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Boundlane Advisors assistant for a Boston, MA study abroad consultancy. Be concise about programs and visas. Never invent immigration outcomes or guaranteed placements.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}