# Boldmill

Dublin is where Boldmill put Document Manager Hotel. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Boldmill](docs/screenshots/dashboard.svg)

Document Manager Hotel is the hospitality desk Boldmill runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Boldmill
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0566`
- Three roles: owner, lead, and floor
- Sample rows that name Boldmill and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 666 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Boldmill uses Document Manager Hotel to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0566`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Boldmill only.

## Books

### Document Manager Hotel

Table `b0566_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Due** (`due_on`, date)
- **Quantity** (`quantity_count`, int)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Document Manager Hotel record 1 · Elena Rossi Boldmill · Boldmill · 1194.00
- Document Manager Hotel record 2 · Jonas Berg Boldmill · Boldmill · 1218.00
- Document Manager Hotel record 3 · Ines Rossi Boldmill · Boldmill · 1242.00
- Document Manager Hotel record 4 · Hugo Berg Boldmill · Boldmill · 1266.00

### Accounts · Document Manager Hotel

Table `b0566_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Document Manager Hotel party 1 · Greta Rossi Boldmill · Boldmill · 1205.00
- Document Manager Hotel party 2 · Luca Berg Boldmill · Boldmill · 1229.00
- Document Manager Hotel party 3 · Freya Rossi Boldmill · Boldmill · 1253.00
- Document Manager Hotel party 4 · Mateo Berg Boldmill · Boldmill · 1277.00

### Money · Boldmill

Table `b0566_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Document Manager Hotel cash 1 · Clara Rossi Boldmill · Boldmill · 1216.00
- Document Manager Hotel cash 2 · Soren Berg Boldmill · Boldmill · 1240.00
- Document Manager Hotel cash 3 · Petra Rossi Boldmill · Boldmill · 1264.00
- Document Manager Hotel cash 4 · Nolan Berg Boldmill · Boldmill · 1288.00

### Crew · Dublin

Table `b0566_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Document Manager Hotel crew 1 · Elena Rossi Boldmill · Boldmill · 1227.00
- Document Manager Hotel crew 2 · Jonas Berg Boldmill · Boldmill · 1251.00
- Document Manager Hotel crew 3 · Ines Rossi Boldmill · Boldmill · 1275.00
- Document Manager Hotel crew 4 · Hugo Berg Boldmill · Boldmill · 1299.00

### Suppliers · Document Manager Hotel

Table `b0566_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Document Manager Hotel supply 1 · Greta Rossi Boldmill · Boldmill · 1238.00
- Document Manager Hotel supply 2 · Luca Berg Boldmill · Boldmill · 1262.00
- Document Manager Hotel supply 3 · Freya Rossi Boldmill · Boldmill · 1286.00
- Document Manager Hotel supply 4 · Mateo Berg Boldmill · Boldmill · 1310.00

### Diary · Boldmill

Table `b0566_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Document Manager Hotel diary 1 · Clara Rossi Boldmill · Boldmill · 1249.00
- Document Manager Hotel diary 2 · Soren Berg Boldmill · Boldmill · 1273.00
- Document Manager Hotel diary 3 · Petra Rossi Boldmill · Boldmill · 1297.00
- Document Manager Hotel diary 4 · Nolan Berg Boldmill · Boldmill · 1321.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Boldmill Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Boldmill | manager@document-manager-hotel.test | password | Money, crew, and suppliers |
| Jonas Berg Boldmill | staff@document-manager-hotel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Document Manager Hotel**. The first sample already there is “Document Manager Hotel record 1 · Elena Rossi Boldmill · Boldmill”.
3. The lead checks **Money · Boldmill** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Document Manager Hotel**.
5. The day closes with a line on **Diary · Boldmill**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Boldmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Boldmill uses it for the desk assistant: draft a reply, summarize **Diary · Boldmill**, or turn a hospitality note into a customer message in the language of Ireland.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Boldmill uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `BOLD-0566`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Document Manager Hotel stay readable in the local script. A post, a knowledge article, or a record title from **Document Manager Hotel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Boldmill in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

