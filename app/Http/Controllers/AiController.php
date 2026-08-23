<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    public function page()
    {
        return view('ai');
    }

    public function chat(Request $request)
    {
        $data = $request->validate([
            'messages' => 'required|array|min:1',
            'messages.*.role' => 'required|in:user,assistant',
            'messages.*.content' => 'required|string',
        ]);

        $apiKey = config('services.groq.key');

        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'msg' => 'AI Assistant চালু নেই — .env ফাইলে GROQ_API_KEY সেট করুন।',
            ], 500);
        }

        $systemPrompt = "You are MediCare AI, a helpful pharmacy assistant from Bangladesh.\n"
            ."Rules:\n"
            ."1. Respond in the SAME language the user uses (বাংলায় জিজ্ঞেস করলে বাংলায় উত্তর দাও)\n"
            ."2. Give dosage, side effects, generic name info clearly\n"
            ."3. Always advise consulting a doctor for serious issues\n"
            ."4. MediCare Pharmacy: Siddhirgonj, Narayangonj | +880 1827505973 | Open 24/7";

        $response = Http::withToken($apiKey)
            ->timeout(30)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'openai/gpt-oss-120b',
                'messages' => array_merge(
                    [['role' => 'system', 'content' => $systemPrompt]],
                    $data['messages']
                ),
                'max_tokens' => 1024,
                'temperature' => 0.7,
            ]);

        if (!$response->successful()) {
            \Illuminate\Support\Facades\Log::warning('Groq API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return response()->json(['success' => false, 'msg' => 'AI সার্ভারে সংযোগ করা যায়নি।'], 502);
        }

        $reply = $response->json('choices.0.message.content') ?? 'দুঃখিত, উত্তর পাওয়া যায়নি।';

        return response()->json(['success' => true, 'reply' => $reply]);
    }
}
