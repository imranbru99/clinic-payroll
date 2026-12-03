# Quarryyard

Open Quarryyard when the clinic in Madrid needs Clinic Payroll handled beside payroll, vendors, and the week's cash.

![Dashboard of Quarryyard](docs/screenshots/dashboard.svg)

Clinic Payroll is the healthcare desk Quarryyard runs in Madrid, Spain. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quarryyard
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUAR-0293`
- Three roles: owner, lead, and floor
- Sample rows that name Quarryyard and are not the rows of another app
- Chat on the public site
- Spain profile: EUR, IVA 21%, timezone Europe/Madrid, locale es_ES, address 393 Calle Alcala
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quarryyard uses Clinic Payroll to keep the day's work in Madrid: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUAR-0293`

This copy is seeded for Spain (EUR, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quarryyard only.

## Books

### Clinic Payroll

Table `b0293_record`.

- **Pay period** (`pay_period`, string)
- **Worker** (`worker_name`, string)
- **Hours** (`hours_worked`, decimal)
- **Priority** (`priority_band`, select)
- **Window start** (`window_start`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Clinic Payroll record 1 · Elena Keller Quarryyard · Quarryyard · 807.00
- Clinic Payroll record 2 · Jonas Lind Quarryyard · Quarryyard · 831.00
- Clinic Payroll record 3 · Ines Keller Quarryyard · Quarryyard · 855.00
- Clinic Payroll record 4 · Hugo Lind Quarryyard · Quarryyard · 879.00

### Accounts · Clinic Payroll

Table `b0293_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)

Sample rows already loaded:

- Clinic Payroll party 1 · Greta Keller Quarryyard · Quarryyard · 818.00
- Clinic Payroll party 2 · Luca Lind Quarryyard · Quarryyard · 842.00
- Clinic Payroll party 3 · Freya Keller Quarryyard · Quarryyard · 866.00
- Clinic Payroll party 4 · Mateo Lind Quarryyard · Quarryyard · 890.00

### Money · Quarryyard

Table `b0293_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Clinic Payroll cash 1 · Clara Keller Quarryyard · Quarryyard · 829.00
- Clinic Payroll cash 2 · Soren Lind Quarryyard · Quarryyard · 853.00
- Clinic Payroll cash 3 · Petra Keller Quarryyard · Quarryyard · 877.00
- Clinic Payroll cash 4 · Nolan Lind Quarryyard · Quarryyard · 901.00

### Crew · Madrid

Table `b0293_crew`.

- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Clinic Payroll crew 1 · Elena Keller Quarryyard · Quarryyard · 840.00
- Clinic Payroll crew 2 · Jonas Lind Quarryyard · Quarryyard · 864.00
- Clinic Payroll crew 3 · Ines Keller Quarryyard · Quarryyard · 888.00
- Clinic Payroll crew 4 · Hugo Lind Quarryyard · Quarryyard · 912.00

### Suppliers · Clinic Payroll

Table `b0293_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Clinic Payroll supply 1 · Greta Keller Quarryyard · Quarryyard · 851.00
- Clinic Payroll supply 2 · Luca Lind Quarryyard · Quarryyard · 875.00
- Clinic Payroll supply 3 · Freya Keller Quarryyard · Quarryyard · 899.00
- Clinic Payroll supply 4 · Mateo Lind Quarryyard · Quarryyard · 923.00

### Diary · Quarryyard

Table `b0293_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Clinic Payroll diary 1 · Clara Keller Quarryyard · Quarryyard · 862.00
- Clinic Payroll diary 2 · Soren Lind Quarryyard · Quarryyard · 886.00
- Clinic Payroll diary 3 · Petra Keller Quarryyard · Quarryyard · 910.00
- Clinic Payroll diary 4 · Nolan Lind Quarryyard · Quarryyard · 934.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quarryyard Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Quarryyard | manager@clinic-payroll.test | password | Money, crew, and suppliers |
| Jonas Lind Quarryyard | staff@clinic-payroll.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Payroll**. The first sample already there is “Clinic Payroll record 1 · Elena Keller Quarryyard · Quarryyard”.
3. The lead checks **Money · Quarryyard** and marks what was paid.
4. Crew changes go on **Crew · Madrid**. Supplier changes go on **Suppliers · Clinic Payroll**.
5. The day closes with a line on **Diary · Quarryyard**.
6. Settings is where the owner changes the logo, the Spain tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quarryyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quarryyard uses it for the desk assistant: draft a reply, summarize **Diary · Quarryyard**, or turn a healthcare note into a customer message in the language of Spain.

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

Quarryyard uses it when a EUR document has to print in the script Madrid actually uses. An invoice prefix `QUAR-0293`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Payroll stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Payroll** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quarryyard in Madrid
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Spain and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

