# Summitandco

Addis Ababa is where Summitandco put Weekly Clinic Review. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Summitandco](docs/screenshots/dashboard.svg)

Weekly Clinic Review is the healthcare desk Summitandco runs in Addis Ababa, Ethiopia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ETB. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Summitandco
- Admin at `/admin` with a dashboard that counts every book in ETB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SUMM-0310`
- Three roles: owner, lead, and floor
- Sample rows that name Summitandco and are not the rows of another app
- Chat on the public site
- Ethiopia profile: ETB, VAT 15%, timezone Africa/Addis_Ababa, locale en_ET, address 410 Bole Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Summitandco uses Weekly Clinic Review to keep the day's work in Addis Ababa: the main record, the people who pay, the money in ETB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SUMM-0310`

This copy is seeded for Ethiopia (ETB, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Summitandco only.

## Books

### Weekly Clinic Review

Table `b0310_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Owner** (`owner_name`, string)
- **Tax** (`tax_amount`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Weekly Clinic Review record 1 · Amara Boateng Summitandco · Summitandco · 1130.00
- Weekly Clinic Review record 2 · Chika Osei Summitandco · Summitandco · 1154.00
- Weekly Clinic Review record 3 · Kwame Boateng Summitandco · Summitandco · 1178.00
- Weekly Clinic Review record 4 · Amina Osei Summitandco · Summitandco · 1202.00

### Accounts · Weekly Clinic Review

Table `b0310_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Approved** (`approved_flag`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Weekly Clinic Review party 1 · Jelani Boateng Summitandco · Summitandco · 1141.00
- Weekly Clinic Review party 2 · Zuri Osei Summitandco · Summitandco · 1165.00
- Weekly Clinic Review party 3 · Kofi Boateng Summitandco · Summitandco · 1189.00
- Weekly Clinic Review party 4 · Ayo Osei Summitandco · Summitandco · 1213.00

### Money · Summitandco

Table `b0310_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Weekly Clinic Review cash 1 · Imani Boateng Summitandco · Summitandco · 1152.00
- Weekly Clinic Review cash 2 · Thabo Osei Summitandco · Summitandco · 1176.00
- Weekly Clinic Review cash 3 · Nia Boateng Summitandco · Summitandco · 1200.00
- Weekly Clinic Review cash 4 · Sefu Osei Summitandco · Summitandco · 1224.00

### Crew · Addis Ababa

Table `b0310_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Weekly Clinic Review crew 1 · Amara Boateng Summitandco · Summitandco · 1163.00
- Weekly Clinic Review crew 2 · Chika Osei Summitandco · Summitandco · 1187.00
- Weekly Clinic Review crew 3 · Kwame Boateng Summitandco · Summitandco · 1211.00
- Weekly Clinic Review crew 4 · Amina Osei Summitandco · Summitandco · 1235.00

### Suppliers · Weekly Clinic Review

Table `b0310_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Weekly Clinic Review supply 1 · Jelani Boateng Summitandco · Summitandco · 1174.00
- Weekly Clinic Review supply 2 · Zuri Osei Summitandco · Summitandco · 1198.00
- Weekly Clinic Review supply 3 · Kofi Boateng Summitandco · Summitandco · 1222.00
- Weekly Clinic Review supply 4 · Ayo Osei Summitandco · Summitandco · 1246.00

### Diary · Summitandco

Table `b0310_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Weekly Clinic Review diary 1 · Imani Boateng Summitandco · Summitandco · 1185.00
- Weekly Clinic Review diary 2 · Thabo Osei Summitandco · Summitandco · 1209.00
- Weekly Clinic Review diary 3 · Nia Boateng Summitandco · Summitandco · 1233.00
- Weekly Clinic Review diary 4 · Sefu Osei Summitandco · Summitandco · 1257.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Summitandco Owner | admin@example.com | password | Every book, settings, and users |
| Amara Boateng Summitandco | manager@weekly-clinic-review.test | password | Money, crew, and suppliers |
| Chika Osei Summitandco | staff@weekly-clinic-review.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Weekly Clinic Review**. The first sample already there is “Weekly Clinic Review record 1 · Amara Boateng Summitandco · Summitandco”.
3. The lead checks **Money · Summitandco** and marks what was paid.
4. Crew changes go on **Crew · Addis Ababa**. Supplier changes go on **Suppliers · Weekly Clinic Review**.
5. The day closes with a line on **Diary · Summitandco**.
6. Settings is where the owner changes the logo, the Ethiopia tax, or the ETB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Summitandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Summitandco uses it for the desk assistant: draft a reply, summarize **Diary · Summitandco**, or turn a healthcare note into a customer message in the language of Ethiopia.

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

Summitandco uses it when a ETB document has to print in the script Addis Ababa actually uses. An invoice prefix `SUMM-0310`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Weekly Clinic Review stay readable in the local script. A post, a knowledge article, or a record title from **Weekly Clinic Review** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Summitandco in Addis Ababa
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in ETB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ethiopia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

