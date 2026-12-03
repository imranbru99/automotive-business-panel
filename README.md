# Swiftbarn

Swiftbarn's Automotive Business Panel is the automotive record: a customer, a job, a price, and the person who did the work.

![Dashboard of Swiftbarn](docs/screenshots/dashboard.svg)

Automotive Business Panel is the automotive desk Swiftbarn runs in Singapore, Singapore. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SGD. Tax is seeded as GST at 9%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Swiftbarn
- Admin at `/admin` with a dashboard that counts every book in SGD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SWIF-0775`
- Three roles: owner, lead, and floor
- Sample rows that name Swiftbarn and are not the rows of another app
- Chat on the public site
- Singapore profile: SGD, GST 9%, timezone Asia/Singapore, locale en_SG, address 875 Orchard Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Swiftbarn uses Automotive Business Panel to keep the day's work in Singapore: the main record, the people who pay, the money in SGD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SWIF-0775`

This copy is seeded for Singapore (SGD, GST 9%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Swiftbarn only.

## Books

### Automotive Business Panel

Table `b0775_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Automotive Business Panel record 1 · Hana Tan Swiftbarn · Swiftbarn · 365.00
- Automotive Business Panel record 2 · Kenji Pham Swiftbarn · Swiftbarn · 389.00
- Automotive Business Panel record 3 · Mei Tan Swiftbarn · Swiftbarn · 413.00
- Automotive Business Panel record 4 · Sora Pham Swiftbarn · Swiftbarn · 437.00

### Accounts · Automotive Business Panel

Table `b0775_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)
- **External reference** (`external_ref`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Automotive Business Panel party 1 · Minh Tan Swiftbarn · Swiftbarn · 376.00
- Automotive Business Panel party 2 · Aya Pham Swiftbarn · Swiftbarn · 400.00
- Automotive Business Panel party 3 · Wei Tan Swiftbarn · Swiftbarn · 424.00
- Automotive Business Panel party 4 · Haruto Pham Swiftbarn · Swiftbarn · 448.00

### Money · Swiftbarn

Table `b0775_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Automotive Business Panel cash 1 · Linh Tan Swiftbarn · Swiftbarn · 387.00
- Automotive Business Panel cash 2 · Jiwoo Pham Swiftbarn · Swiftbarn · 411.00
- Automotive Business Panel cash 3 · An Tan Swiftbarn · Swiftbarn · 435.00
- Automotive Business Panel cash 4 · Riku Pham Swiftbarn · Swiftbarn · 459.00

### Crew · Singapore

Table `b0775_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Automotive Business Panel crew 1 · Hana Tan Swiftbarn · Swiftbarn · 398.00
- Automotive Business Panel crew 2 · Kenji Pham Swiftbarn · Swiftbarn · 422.00
- Automotive Business Panel crew 3 · Mei Tan Swiftbarn · Swiftbarn · 446.00
- Automotive Business Panel crew 4 · Sora Pham Swiftbarn · Swiftbarn · 470.00

### Suppliers · Automotive Business Panel

Table `b0775_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Automotive Business Panel supply 1 · Minh Tan Swiftbarn · Swiftbarn · 409.00
- Automotive Business Panel supply 2 · Aya Pham Swiftbarn · Swiftbarn · 433.00
- Automotive Business Panel supply 3 · Wei Tan Swiftbarn · Swiftbarn · 457.00
- Automotive Business Panel supply 4 · Haruto Pham Swiftbarn · Swiftbarn · 481.00

### Diary · Swiftbarn

Table `b0775_diary`.

- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Automotive Business Panel diary 1 · Linh Tan Swiftbarn · Swiftbarn · 420.00
- Automotive Business Panel diary 2 · Jiwoo Pham Swiftbarn · Swiftbarn · 444.00
- Automotive Business Panel diary 3 · An Tan Swiftbarn · Swiftbarn · 468.00
- Automotive Business Panel diary 4 · Riku Pham Swiftbarn · Swiftbarn · 492.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Swiftbarn Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tan Swiftbarn | manager@automotive-business-panel.test | password | Money, crew, and suppliers |
| Kenji Pham Swiftbarn | staff@automotive-business-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Automotive Business Panel**. The first sample already there is “Automotive Business Panel record 1 · Hana Tan Swiftbarn · Swiftbarn”.
3. The lead checks **Money · Swiftbarn** and marks what was paid.
4. Crew changes go on **Crew · Singapore**. Supplier changes go on **Suppliers · Automotive Business Panel**.
5. The day closes with a line on **Diary · Swiftbarn**.
6. Settings is where the owner changes the logo, the Singapore tax, or the SGD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Swiftbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Swiftbarn uses it for the desk assistant: draft a reply, summarize **Diary · Swiftbarn**, or turn a automotive note into a customer message in the language of Singapore.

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

Swiftbarn uses it when a SGD document has to print in the script Singapore actually uses. An invoice prefix `SWIF-0775`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Automotive Business Panel stay readable in the local script. A post, a knowledge article, or a record title from **Automotive Business Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Swiftbarn in Singapore
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in SGD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Singapore and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

