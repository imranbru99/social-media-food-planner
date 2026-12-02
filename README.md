# Oakdesk

Social Media Food Planner is the operating desk Oakdesk uses in Casablanca for restaurant work: customers, stock, money, and the people on the kitchen.

![Dashboard of Oakdesk](docs/screenshots/dashboard.svg)

Social Media Food Planner is the restaurant desk Oakdesk runs in Casablanca, Morocco. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MAD. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Oakdesk
- Admin at `/admin` with a dashboard that counts every book in MAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `OAKD-0121`
- Three roles: owner, lead, and floor
- Sample rows that name Oakdesk and are not the rows of another app
- Chat on the public site
- Morocco profile: MAD, VAT 20%, timezone Africa/Casablanca, locale fr_MA, address 221 Boulevard Zerktouni
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Oakdesk uses Social Media Food Planner to keep the day's work in Casablanca: the main record, the people who pay, the money in MAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `OAKD-0121`

This copy is seeded for Morocco (MAD, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Oakdesk only.

## Books

### Social Media Food Planner

Table `b0121_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Quantity** (`quantity_count`, int)
- **Window start** (`window_start`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Social Media Food Planner record 1 · Amara Okeke Oakdesk · Oakdesk · 2339.00
- Social Media Food Planner record 2 · Chika Mwangi Oakdesk · Oakdesk · 2363.00
- Social Media Food Planner record 3 · Kwame Okeke Oakdesk · Oakdesk · 2387.00
- Social Media Food Planner record 4 · Amina Mwangi Oakdesk · Oakdesk · 2411.00

### Accounts · Social Media Food Planner

Table `b0121_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Social Media Food Planner party 1 · Jelani Okeke Oakdesk · Oakdesk · 2350.00
- Social Media Food Planner party 2 · Zuri Mwangi Oakdesk · Oakdesk · 2374.00
- Social Media Food Planner party 3 · Kofi Okeke Oakdesk · Oakdesk · 2398.00
- Social Media Food Planner party 4 · Ayo Mwangi Oakdesk · Oakdesk · 2422.00

### Money · Oakdesk

Table `b0121_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Social Media Food Planner cash 1 · Imani Okeke Oakdesk · Oakdesk · 2361.00
- Social Media Food Planner cash 2 · Thabo Mwangi Oakdesk · Oakdesk · 2385.00
- Social Media Food Planner cash 3 · Nia Okeke Oakdesk · Oakdesk · 2409.00
- Social Media Food Planner cash 4 · Sefu Mwangi Oakdesk · Oakdesk · 2433.00

### Crew · Casablanca

Table `b0121_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Social Media Food Planner crew 1 · Amara Okeke Oakdesk · Oakdesk · 2372.00
- Social Media Food Planner crew 2 · Chika Mwangi Oakdesk · Oakdesk · 2396.00
- Social Media Food Planner crew 3 · Kwame Okeke Oakdesk · Oakdesk · 2420.00
- Social Media Food Planner crew 4 · Amina Mwangi Oakdesk · Oakdesk · 2444.00

### Suppliers · Social Media Food Planner

Table `b0121_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Social Media Food Planner supply 1 · Jelani Okeke Oakdesk · Oakdesk · 2383.00
- Social Media Food Planner supply 2 · Zuri Mwangi Oakdesk · Oakdesk · 2407.00
- Social Media Food Planner supply 3 · Kofi Okeke Oakdesk · Oakdesk · 2431.00
- Social Media Food Planner supply 4 · Ayo Mwangi Oakdesk · Oakdesk · 2455.00

### Diary · Oakdesk

Table `b0121_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Social Media Food Planner diary 1 · Imani Okeke Oakdesk · Oakdesk · 2394.00
- Social Media Food Planner diary 2 · Thabo Mwangi Oakdesk · Oakdesk · 2418.00
- Social Media Food Planner diary 3 · Nia Okeke Oakdesk · Oakdesk · 2442.00
- Social Media Food Planner diary 4 · Sefu Mwangi Oakdesk · Oakdesk · 2466.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Oakdesk Owner | admin@example.com | password | Every book, settings, and users |
| Amara Okeke Oakdesk | manager@social-media-food-planner.test | password | Money, crew, and suppliers |
| Chika Mwangi Oakdesk | staff@social-media-food-planner.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Social Media Food Planner**. The first sample already there is “Social Media Food Planner record 1 · Amara Okeke Oakdesk · Oakdesk”.
3. The lead checks **Money · Oakdesk** and marks what was paid.
4. Crew changes go on **Crew · Casablanca**. Supplier changes go on **Suppliers · Social Media Food Planner**.
5. The day closes with a line on **Diary · Oakdesk**.
6. Settings is where the owner changes the logo, the Morocco tax, or the MAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Oakdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Oakdesk uses it for the desk assistant: draft a reply, summarize **Diary · Oakdesk**, or turn a restaurant note into a customer message in the language of Morocco.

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

Oakdesk uses it when a MAD document has to print in the script Casablanca actually uses. An invoice prefix `OAKD-0121`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Social Media Food Planner stay readable in the local script. A post, a knowledge article, or a record title from **Social Media Food Planner** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Oakdesk in Casablanca
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in MAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Morocco and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

