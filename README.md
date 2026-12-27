# AI Proposal Generator SaaS: Client URL to PDF Sketch

A Laravel sketch that scrapes a client homepage title and meta description, asks a language model for proposal HTML, saves it, and offers a PDF download.

Write-up with honest limits: https://muhammadrauf.com/ai-proposal-generator-saas-client-url-pdf/

## Honest scope first

This is a sketch, not a proposal SaaS ready for client work. Do not generate real client proposals until authentication, private ownership, safe scraping, structured pricing, and human review exist.

- Every route is public: create, generate, show, and PDF download. There is no authentication, authorisation, team scope, signed client link, expiry, rate limit, captcha, quota, or processing budget. A guest proposal is saved under user 1, so ownership is false and a stranger can spend scraping and model money.
- Proposal pages and PDFs use sequential numbers with no ownership check. Anyone can change the number and request another freelancer proposal, including client address, project description, scope, and pricing.
- Pricing is invented. The form collects only a client URL and a project description up to 1,000 characters. No rate, package, currency, tax, deposit, milestone split, revision count, expenses, validity, timeline, deliverables, exclusions, client responsibilities, freelancer profile, portfolio, or proof is collected. The prompt still requests a pricing table, with no server calculation or total validation.
- Client research is one homepage title and meta description extracted by regular expression. Services, about, audience, decision maker, problem, budget, and discovery notes are not read. Meta attribute order can break extraction, entities are not decoded, JavaScript pages can return an empty shell, and scrape failure still generates a generic draft labelled only by context unavailable in the prompt.
- The scraper is SSRF shaped. A valid URL is fetched with a five second timeout but no private address guard, localhost or metadata block, DNS rebinding defence, redirect revalidation, response size cap, or content type policy. Scraped title, meta text, and project description enter one prompt with no untrusted data boundary.
- Mock mode is the default when the key is missing. It saves a short labelled mock page with no pricing table as a real proposal and redirects to its show page. Mock HTML interpolates client address and project description without escaping. Live model HTML is stored without sanitisation or an allowed tag policy. An empty key does not select mock mode.
- The model name is hardcoded to an older 3.5 class model with a 1,000 token cap, despite README language about GPT-4 or 3.5 and a three page proposal. There is no section schema, completeness check, tone or language control, edit screen, version history, approval step, timeout, retry, usage record, cost ceiling, queue, or duplicate submission guard. Provider exception messages are returned raw.
- PDF export raises memory to 256 MB and loads stored HTML into Dompdf. There is no branded template, cover, page numbers, footer, validity date, signature block, font policy, sanitisation, or explicit remote resource policy. Sending, client view tracking, acceptance, e-signature, deposit invoice, reminders, and status pipeline do not exist.
- The Laravel shell is missing: no artisan, bootstrap, configuration, environment example, migrations, base controller, user model, Blade views, factory, lockfile, or tests. The front controller references a bootstrap file that is not committed.

## What is in the code

- ProposalController with create, generate, show, and PDF download actions.
- ScraperService with title and meta description extraction and a five second timeout.
- Proposal model with user, client URL, project description, and content HTML fields.
- Web routes for create, generate, show, and PDF.
- Requirements document describing the intended SaaS.

## Installation

The committed code cannot assemble until the missing Laravel shell, authentication, migrations, views, and environment example are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/AI-Proposal-Generator-SaaS.git
cd AI-Proposal-Generator-SaaS
composer install
```

Keep routes private and authenticated before any real client address or proposal is stored. Fixture clients only during development.

## Configuration

Environment variable names referenced by the code and README:

- `OPENAI_API_KEY`

No environment example or boot time validation is committed. The key is read directly from the environment with mock as the default. The model name is hardcoded with no timeout, retry, usage record, or cost ceiling configuration.

## Testing

No test suite is committed. Before real use, add fixture tests covering authenticated ownership, quotas, safe scraping, private and redirecting addresses, structured pricing totals, section validation, mock labelling, HTML sanitisation, provider failure, double submit, PDF template rendering, signed client links, and acceptance flow.

Dependencies, Laravel, client scraping, model generation, and PDF rendering were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Assemble the Laravel shell with authentication, teams, migrations, views, environment example, lockfile, and tests.
2. Require permission before scraping or generation, with quotas and private proposal policies on every read and export.
3. Make scraping safe with public address, DNS, redirect, size, and content type controls, plus extracted context preview.
4. Collect commercial facts and calculate pricing on the server from freelancer entered line items.
5. Generate structured sections with validation, editing, version history, and review blockers before export.
6. Render PDF from a branded template, then add sending, signed client links, acceptance, e-signature, deposit, and status tracking.
7. Label mock mode in the interface and keep sample drafts out of client ready records.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Fixture clients only in issues and tests, never real proposal material.

## License

MIT, see [LICENSE](LICENSE).
