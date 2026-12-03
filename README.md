# Intuit Billings — website

## Netlify edition

This copy can be deployed on Netlify without PHP hosting. Netlify runs PHP only
during the build to render the public pages into `dist/`. Set the build command
to `php build-netlify.php` and the publish directory to `dist` (both are already
specified in `netlify.toml`). Enable form detection in Netlify. The contact form
uses Netlify Forms and stores submissions in the Netlify dashboard. Set an email
notification under Forms > Submission notifications after deployment if desired.

Online payments remain disabled in this static edition. Do not put Square secret
keys in this repository or expect the original PHP payment handler to run on
Netlify. A future payment integration needs a secure server function.

Before publishing, verify the company phone, email, address, hours, prices,
service claims, and legal policy terms in `includes/config.php`. The sitemap
uses `intuitbillingsllc.com`; several email addresses in the source use a
different domain and need confirmation.

A small, dependency-free PHP website for a US bookkeeping practice. No framework,
no build step, no Composer. Every page is a plain PHP file that includes a shared
header and footer.

## Running it locally

PHP is not installed system-wide on this Mac, but XAMPP is, so its PHP binary works:

```bash
/Applications/XAMPP/bin/php -S localhost:8787 -t /Users/kunal/claude/rna /Users/kunal/claude/rna/router.php
```

Then open <http://localhost:8787>.

To install PHP properly instead (recommended if you'll work on this often):

```bash
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)" && brew install php
```

`router.php` is only for the built-in dev server — it reproduces what `.htaccess`
does on Apache (clean URLs, the custom 404, blocked private folders).

## Layout

```
index.php          Home — hero, stats, services, process, pricing, testimonials, FAQ
services.php       Detail page for all six services
pricing.php        Three plans, comparison table, add-ons
about.php          Practice background and commitments
contact.php        Contact form + call panel; also processes the POST
thanks.php         Post-submission confirmation
pay.php            Card payment page (Square Web Payments SDK)
terms.php          Terms of Service
privacy.php        Privacy Policy
refunds.php        Refund & Cancellation Policy
pay-process.php    Server-side: validates and charges through Square
receipt.php        Payment confirmation
404.php            Not-found page
router.php         Dev-server router (not used in production)

includes/
  config.php       ALL site content: company details, services, pricing, FAQ, form settings
  functions.php    Helpers: cfg(), e(), CSRF, flash messages, inline SVG icons
  header.php       <head>, header, nav, JSON-LD schema
  footer.php       Footer + floating call button
  partials/        Reusable blocks: cta, pricing-cards, faq

lib/lead.php       Form validation, spam checks, CSV logging, notification email
lib/square.php     Square config, payment call, error mapping, payment log
assets/            style.css, main.js, favicon.svg
storage/           leads.csv and payments.csv (gitignored, blocked from the web)
includes/config.local.php   Your Square keys — gitignored, never committed
```

## Editing content

Almost everything is in `includes/config.php` — phone number, email, address, hours,
the six services, the three pricing tiers, FAQ entries, testimonials and stats. Change
it there and every page updates.

### Before launch — things to replace

| What | Where |
| --- | --- |
| Phone `+1 (415) 555-0142` and `phone_e164` | `includes/config.php` → `company` |
| Email, street address, hours | `includes/config.php` → `company` |
| Pricing ($299 / $549 / $949) | `includes/config.php` → `pricing` |
| Stats (240+ clients, 11 yrs, 98%) | `includes/config.php` → `stats` |
| Testimonials — these are placeholders | `includes/config.php` → `testimonials` |
| Social profile URLs (currently `#`) | `includes/config.php` → `social` |
| Credentials — only claim what you hold | `includes/config.php` → `credentials` |
| `example.com` in the sitemap | `sitemap.xml` |
| Square credentials (sandbox → production) | `includes/config.local.php` |

The testimonials, client counts and credentials are invented placeholder copy. Swap
them for real ones before the site goes live — published testimonials that aren't
real are an FTC problem, not just a style one.

## The contact form

`contact.php` posts to itself, validates, then redirects to `thanks.php` (POST/redirect/GET,
so a refresh never resubmits).

Each submission is:

1. **Logged** to `storage/leads.csv` — always, as the backup of record.
2. **Emailed** to `form.to` in `config.php` via PHP `mail()`, with the sender's address
   as `Reply-To`.

If both fail, the visitor is told the message did not send and is given the phone
number — the form never claims success it cannot back up.

Protections in place: a per-session CSRF token, a hidden honeypot field, a minimum
fill time (3s), a link-count check, server-side validation of every field, and
select values checked against the allowed list. All output is escaped.

### Email in production

`mail()` needs a configured MTA and messages often land in spam. On a shared host it
usually works as-is. Otherwise set `form.use_mail` to `false` and either read
`storage/leads.csv`, or drop in PHPMailer/Symfony Mailer with SMTP credentials and
call it from `lead_notify()` in `lib/lead.php`.

## Square payments

`pay.php` takes card payments through Square's **Web Payments SDK**. Card details go
from the browser straight into Square's hosted iframe and come back as a single-use
token — **no card number ever reaches this server**, which keeps you out of the
heavier PCI scope.

Until credentials are set, the page shows a polite "not switched on yet" notice with
the phone number instead of a broken form. Nothing to comment out.

### Switching it on

1. Create an application at <https://developer.squareup.com/apps>.
2. Copy the example config and fill in your **Sandbox** values first:

```bash
cp includes/config.local.example.php includes/config.local.php
```

   You need three values — Application ID and Access Token from the app's
   **Credentials** tab, and the Location ID from its **Locations** tab.

3. Reload `/pay.php`. You should see a "Test mode" banner and a live card field.
4. Pay with a Square test card: `4111 1111 1111 1111`, any future expiry, CVV `111`,
   postcode `94114`. Check the row that lands in `storage/payments.csv`.
5. When it works, set `environment` to `production` in `config.local.php` and swap in
   the production Application ID, Access Token and Location ID.

`includes/config.local.php` is gitignored and blocked by `.htaccess`. You can use
environment variables instead — `SQUARE_ENVIRONMENT`, `SQUARE_APPLICATION_ID`,
`SQUARE_LOCATION_ID`, `SQUARE_ACCESS_TOKEN` — which override the file. The access
token is only ever read server-side and is never rendered into a page; only the
application and location IDs reach the browser, which is how Square intends it.

### What the payment flow does

- Validates the amount server-side against `square.min_amount` / `max_amount`
  (defaults $25–$25,000) — the browser's number is never trusted.
- Issues one idempotency key per rendered form, so a double-click or a refresh
  cannot charge twice.
- Maps Square's error codes to messages a cardholder can act on ("declined", "CVV did
  not match") rather than showing raw API codes.
- Logs each payment to `storage/payments.csv` — id, amount, card brand, last 4,
  receipt URL. Never the card number.
- Redirects to `receipt.php`, which shows the amount, last 4 and the Square receipt link.

**Production requires HTTPS.** Square's SDK refuses to load over plain HTTP on a real
domain, and you should not take card details without it either.

### Recurring billing

This is built for one-off payments — invoices, and the first month of a plan. True
auto-billing of monthly clients needs Square's Cards (card-on-file) and Subscriptions
APIs, which is a separate piece of work on top of what is here.

## Getting approved by Square

Payment processors underwrite the **website**, not just the business. Most declines are
for missing policy pages, a vague description of what is being sold, or details that do
not match the account. Here is what the site now carries, and where:

| What Square looks for | Where it is |
| --- | --- |
| Legal business name and address | Footer on every page; both policy pages |
| Working phone number and email | Header, footer, contact page, payment page |
| Customer service hours | Footer, contact page, payment page |
| Clear description of what is sold | Home, services page, and "What this pays for" on `pay.php` |
| Prices, stated in USD | Pricing page, footer note, payment page |
| Refund and cancellation policy | `refunds.php`, linked in the footer and at checkout |
| Delivery / fulfilment timing | "When services are delivered" in `refunds.php`; also on `pay.php` |
| Terms of Service | `terms.php` |
| Privacy Policy | `privacy.php` |
| Accepted card brands shown | Card-brand row on `pay.php` |
| Statement descriptor disclosed | Under the card field and in `refunds.php` |
| Customer consent before charging | Required checkbox on `pay.php`, enforced server-side |
| Secure checkout | Square-hosted card field; no card data touches this server |
| No prohibited-business signals | Bookkeeping services only; explicit "not a CPA firm" disclaimer |

**Edit the business facts in `includes/config.php` under `legal` and `company`.** They
must match your Square account exactly — a mismatch between the legal entity name on
the site and on the account is a common reason for a hold.

### Before you submit for review

1. **Deploy to your real domain over HTTPS.** Square's SDK refuses to load over plain
   HTTP, and a reviewer cannot look at `localhost`.
2. **Replace the placeholder phone number.** `+1 (415) 555-0142` is a reserved
   fictional number — it will fail verification.
3. **Replace the invented social proof.** The testimonials, "240+ businesses", "11 yrs",
   "98% retention" and the credential badges (QuickBooks ProAdvisor, Xero Certified,
   Gusto Partner, AIPB Member) are placeholder copy I wrote. Claiming certifications you
   do not hold, or reviews that did not happen, risks far more than a declined
   application.
4. **Set `legal.entity`, `legal.state` and `legal.governing_law`** to your real
   registered entity.
5. **Match `legal.descriptor` to the statement descriptor** configured in your Square
   dashboard, so the site tells customers the truth about what they will see on their
   statement.
6. **Have a lawyer read the three policy pages.** They are solid, specific drafts built
   around how this business actually works — not generic filler — but they are not legal
   advice and I am not your attorney. The refund terms in particular commit you to
   things (full refund before work starts, fee credited for a missed close); make sure
   you are happy to be held to them.

Approval is Square's decision and nothing here guarantees it. What this does is remove
the usual reasons for a decline.

## Deploying

Copy the folder to the web root. Requirements: PHP 8.0+, and `storage/` writable by
the web server (`chmod 775 storage`).

- **Apache** — `.htaccess` is already set up (clean URLs, 404, security headers,
  blocked private folders). Make sure `AllowOverride All` is on.
- **nginx** — no `.htaccess` support, so add to your server block:

```nginx
location ~ ^/(storage|includes|lib)/ { deny all; }
error_page 404 /404.php;
location / { try_files $uri $uri.php $uri/ /404.php; }
```

Serve over HTTPS — the form collects personal details.

## Notes

- **Design:** bold/high-contrast direction — Inter at weights 700–900 with tight
  tracking, ink `#111111`, accent green `#00c27a` and sand `#f3f1ec`. Sections are
  full-bleed colour blocks (`.block-ink`, `.block-accent`, `.section-sand`) rather
  than pale tints; every colour is a token at the top of `assets/css/style.css`.
- The site is light by default on every device. Dark mode is opt-in through the
  header toggle and is remembered in `localStorage`.
- **No invented social proof.** `credentials` and `testimonials` in
  `includes/config.php` are deliberately empty — the badge row and the testimonial
  section hide themselves until you add real ones, and the home page shows the
  "we are new" block instead. `stats` are commitments you can keep from day one,
  not a track record.
- JavaScript is enhancement only: navigation, the form and every link work without it.
- Accessibility: skip link, visible focus rings, labelled fields, inline errors tied
  to their inputs, `prefers-reduced-motion` respected.
- The site is not a git repository yet. `git init` if you want version control.
