# Product Requirements Document (PRD)

**Project Title:** AI Proposal Generator SaaS
**Category:** PHP/Laravel - AI SaaS
**Target Audience:** Freelancers, Marketing Agencies.

## 1. Executive Summary & Objective
Writing business proposals is tedious. The "AI Proposal Generator SaaS" lets a freelancer input a client's website URL and a brief project description (e.g., "Build a React Native app"). The Laravel backend scrapes the client's site for context and generates a highly tailored, professional 3-page proposal (Cover Letter, Scope of Work, Pricing Table) formatted in Markdown.

## 2. Core Features & Capabilities
- **Background Scraping:** Uses `GuzzleHttp` to fetch the client's homepage `<title>` and `<meta description>` to understand their brand tone.
- **LLM Proposal Engine:** Generates a structured proposal.
- **Document Export:** Uses `barryvdh/laravel-dompdf` to convert the generated Markdown/HTML proposal into a polished PDF that the user can download and send to their client.

## 3. Technical Specifications & Architecture
- **Language/Framework:** PHP 8.2+, Laravel 10/11.
- **Paradigm:** Document Generation SaaS.
- **Dependencies:** `openai-php/client`, `guzzlehttp/guzzle`, `barryvdh/laravel-dompdf`.

### 3.1 Required Directory Structure
```text
AI_Proposal_Generator_SaaS/
├── AI_Proposal_Generator_SaaS_PRD.md
├── README.md
├── composer.json
├── .gitignore
├── LICENSE
├── app/
│   ├── Http/Controllers/ProposalController.php
│   ├── Services/ScraperService.php
│   └── Models/Proposal.php
├── public/
│   └── index.php
└── routes/
    └── web.php
```

## 4. Organic Git & Anti-Bot Strategy
- **README Style:** "Freelance Utility" style.
- **Commit Strategy (Backdating Script):**
  - **Commit 1:** Message: `Setup AI Proposal Generator`.
  - **Commit 2:** Message: `Add Guzzle scraper for client context fetching`.
  - **Commit 3:** Message: `Integrate LLM proposal engine and domPDF export`.

## 5. Security & Edge Cases
- **PDF Generation Limits:** `dompdf` can be memory intensive. The Laravel controller should ideally chunk the HTML or increase the PHP memory limit temporarily (`ini_set('memory_limit', '256M')`) just for the PDF rendering step to prevent 500 errors on large proposals.
