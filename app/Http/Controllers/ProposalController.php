<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proposal;
use App\Services\ScraperService;
use OpenAI;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    public function create()
    {
        return view('proposals.create');
    }

    public function generate(Request $request, ScraperService $scraper)
    {
        $request->validate([
            'client_url' => 'required|url',
            'project_desc' => 'required|string|max:1000',
        ]);

        // 1. Scrape context
        $clientContext = $scraper->scrapeClientContext($request->client_url);

        // 2. Generate Proposal Content
        try {
            $client = OpenAI::client(env('OPENAI_API_KEY', 'mock'));

            $prompt = "You are a professional freelance consultant. Write a business proposal for a project described as: '{$request->project_desc}'.\n" .
                      "The client's website context is: {$clientContext}.\n" .
                      "Include an Introduction, Scope of Work, and a simple Pricing Table. Format as HTML.";

            if (env('OPENAI_API_KEY', 'mock') === 'mock') {
                $htmlContent = "<h1>Proposal</h1><p>Mock proposal for {$request->client_url}</p><h2>Scope</h2><p>{$request->project_desc}</p>";
            } else {
                $result = $client->chat()->create([
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                    'max_tokens' => 1000,
                ]);
                $htmlContent = $result->choices[0]->message->content;
            }

            $proposal = Proposal::create([
                'user_id' => Auth::id() ?? 1, // Fallback for testing
                'client_url' => $request->client_url,
                'project_desc' => $request->project_desc,
                'content_html' => $htmlContent,
            ]);

            return redirect()->route('proposals.show', $proposal->id);

        } catch (\Exception $e) {
            return back()->withError("Failed to generate proposal: " . $e->getMessage());
        }
    }

    public function show(Proposal $proposal)
    {
        return view('proposals.show', compact('proposal'));
    }

    public function downloadPdf(Proposal $proposal)
    {
        // Increase memory limit for DOMPDF rendering
        ini_set('memory_limit', '256M');

        $pdf = Pdf::loadHTML($proposal->content_html);
        
        return $pdf->download('proposal_' . $proposal->id . '.pdf');
    }
}
