# AI Proposal Generator SaaS

A freelance utility that drastically cuts down the time required to write business proposals. Just provide a client's website URL and a short description of the project. The app scrapes the client's homepage to understand their tone, generates a 3-page customized proposal using an LLM, and exports it as a polished PDF.

## Features
- **Client Scraping:** Uses GuzzleHTTP to grab the `<title>` and `<meta description>` of the target client.
- **AI Copywriting:** Uses GPT-4 (or 3.5) to write a Cover Letter, Scope of Work, and Pricing Table.
- **PDF Export:** Uses `barryvdh/laravel-dompdf` to convert the generated HTML proposal into a downloadable PDF document.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Set up environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Add your OpenAI API Key:
   ```text
   OPENAI_API_KEY="sk-..."
   ```
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Start the server:
   ```bash
   php artisan serve
   ```
