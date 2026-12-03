<?php
/**
 * Central site configuration. Edit this file to change business details,
 * services, pricing and FAQ copy — the pages read everything from here.
 */

$site = [
    'company' => [
        'name'        => 'Intuit Billings',
        'short_name'  => 'IB',
        'tagline'     => 'Bookkeeping arranged around your business.',
        'founded'     => 2026,
        'phone'       => '+1 (800) 986-5516',
        'phone_e164'  => '+18009865516',
        'email'       => 'customersupport@intuitbillings.com',
        'billing_email' => 'intuitbillingllc@gmail.com',
        'website'     => 'intuitbillingsllc.com',
        'address'     => '7410 N Hoyne Ave',
        'city'        => 'Chicago, IL 60645',
        'hours'       => 'Mon–Fri, 8:00am – 6:00pm PT',
        'response'    => 'We reply to every inquiry within one business day.',
    ],

    // Add confirmed profile URLs when available.
    'social' => [],

    // Certifications you ACTUALLY hold. Left empty on purpose — the badges
    // disappear from the site until you add real ones. Never list a
    // certification you have not earned.
    'credentials' => [
        // 'QuickBooks Online ProAdvisor',
        // 'Xero Certified Advisor',
    ],

    // Commitments, not history. A new practice has no track record to quote,
    // so these are promises you can actually keep from day one.
    'stats' => [
        ['value' => '6 months', 'label' => 'service option'],
        ['value' => 'Flat fee', 'label' => 'agreed in writing before we start'],
        ['value' => '1 day',    'label' => 'to answer any email you send us'],
        ['value' => '12 months', 'label' => 'annual service option'],
    ],

    'services' => [
        [
            'slug'  => 'bookkeeping',
            'icon'  => 'ledger',
            'title' => 'Bookkeeping',
            'blurb' => 'Transaction categorization, general ledger reconciliation, and organized financial records on the schedule agreed with you.',
            'points' => [
                'Bank, credit card and loan reconciliation',
                'Accounts payable and receivable tracking',
                'Chart of accounts built for your industry',
                'Documented reconciliation checklist',
            ],
        ],
        [
            'slug'  => 'cleanup-catchup',
            'icon'  => 'broom',
            'title' => 'Cleanup &amp; Catch-Up',
            'blurb' => 'Months — or years — behind? We rebuild your file from source documents and hand back books that tie out.',
            'points' => [
                'Diagnostic review before any work begins',
                'Undeposited funds and duplicate entries cleared',
                'Prior-period reconciliation to the bank statement',
                'Fixed-fee quote, no open-ended hourly billing',
            ],
        ],
        [
            'slug'  => 'financial-reporting',
            'icon'  => 'chart',
            'title' => 'Financial Reporting',
            'blurb' => 'Financial statement preparation, billing and accounting support, and a plain-English summary of what changed.',
            'points' => [
                'Financial statement preparation',
                'Budget-to-actual variance reporting',
                'Class, location or project-level tracking',
                'Review call when included in your agreement',
            ],
        ],
        [
            'slug'  => 'payroll',
            'icon'  => 'people',
            'title' => 'Payroll Processing &amp; Record Management',
            'blurb' => 'Subscription-based support for payroll processing, payroll record maintenance, financial record organization, and payroll-to-ledger reconciliation.',
            'points' => [
                'Payroll processed in Gusto, ADP or Paychex',
                'New-hire and contractor onboarding',
                'Payroll record management and liability reconciliation',
                'Year-end W-2 and 1099-NEC filing',
            ],
        ],
        [
            'slug'  => 'sales-tax',
            'icon'  => 'receipt',
            'title' => 'Sales Tax Filing',
            'blurb' => 'Multi-state nexus tracked, returns filed before the deadline, and liability accounts that balance.',
            'points' => [
                'Nexus review across states where you sell',
                'Monthly, quarterly and annual returns',
                'Marketplace facilitator reconciliation',
                'Notice response and penalty abatement help',
            ],
        ],
        [
            'slug'  => 'tax-prep-liaison',
            'icon'  => 'shield',
            'title' => 'Tax-Ready Handoff',
            'blurb' => 'Your CPA gets a complete, documented year-end package — so you are not paying them to fix bookkeeping.',
            'points' => [
                'Year-end adjusting journal entries',
                'Fixed asset and depreciation schedules',
                'Document package delivered to your CPA',
                'Audit-ready supporting documentation',
            ],
        ],
    ],

    // Total prices provided by the business owner for each service term.
    'pricing' => [
        [
            'name'     => 'Six-month service',
            'price'    => 649,
            'period'   => 'total for 6 months',
            'best_for' => 'A six-month bookkeeping arrangement',
            'features' => [
                'Bookkeeping scope confirmed in writing',
                'Delivery schedule agreed before payment',
                '30-day money-back guarantee on every payment',
            ],
            'featured' => false,
        ],
        [
            'name'     => 'Annual service',
            'price'    => 999,
            'period'   => 'total for 12 months',
            'best_for' => 'A twelve-month bookkeeping arrangement',
            'features' => [
                'Bookkeeping scope confirmed in writing',
                'Delivery schedule agreed before payment',
                '30-day money-back guarantee on every payment',
            ],
            'featured' => false,
        ],
    ],

    'steps' => [
        ['title' => 'Free 30-minute call', 'body' => 'We look at your current file together, find what is broken, and tell you honestly whether you need us.'],
        ['title' => 'Clear proposal',   'body' => 'You choose a six-month or annual service term, with scope and delivery dates agreed in writing.'],
        ['title' => 'Onboarding','body' => 'We collect the records and access needed for the work, then confirm the delivery timetable in your agreement.'],
        ['title' => 'Work delivered','body' => 'Statements and other agreed work are delivered on the schedule in your agreement.'],
    ],

    // No testimonials yet — a new practice has no clients to quote. Add real
    // ones here as they come in and the section fills itself; until then the
    // site shows the honest 'working with a new practice' block instead.
    'testimonials' => [],

    'new_practice' => [
        [
            'icon'  => 'people',
            'title' => 'You get the founder, not a junior',
            'body'  => 'Your books are done by the person who owns the practice. No account manager relaying questions, no file passed to whoever is free that week.',
        ],
        [
            'icon'  => 'receipt',
            'title' => 'Pricing stated up front',
            'body'  => 'The total price for your chosen service term is shown clearly. Any additional work is quoted before it begins.',
        ],
        [
            'icon'  => 'shield',
            'title' => 'Choose a billing arrangement',
            'body'  => 'Choose a six-month or annual arrangement. We put the scope, price, delivery schedule and cancellation terms in writing before you pay.',
        ],
    ],

    'faqs' => [
        [
            'q' => 'You are a new practice. Why should I trust you with my books?',
            'a' => 'Intuit Billings is a new practice, so we do not present invented reviews. We explain our scope and pricing in writing, and you can ask us how we will deliver and document the work before you engage us.',
        ],
        [
            'q' => 'Do you work with QuickBooks, Xero, or something else?',
            'a' => 'Both, plus Wave and Zoho Books. If you already have a file we will work in it. If you are starting fresh we usually recommend QuickBooks Online for service businesses and Xero for inventory-heavy ones, and we set it up at no extra cost.',
        ],
        [
            'q' => 'How far behind can I be before it is too late?',
            'a' => 'As long as you can get us bank statements and receipts, the books can be reconstructed — a file three years behind is still recoverable. Catch-up work is quoted separately as a one-time flat amount, agreed before any work starts.',
        ],
        [
            'q' => 'Are you a CPA firm? Can you file my tax return?',
            'a' => 'We are a bookkeeping practice, not a CPA firm, so we do not sign or file income tax returns. We do prepare the complete year-end package your CPA needs, and we work directly with them so you are not stuck relaying messages. We do file sales tax and payroll returns.',
        ],
        [
            'q' => 'What does onboarding actually require from me?',
            'a' => 'Read-only access to your bank and card accounts, an invite to your accounting file, and about 45 minutes of your time on a kickoff call. We handle the rest.',
        ],
        [
            'q' => 'Is there a contract or a minimum term?',
            'a' => 'We offer six-month and annual service arrangements. You can request cancellation at any time; the effective date and any remaining balance are explained in your written terms. Every payment has a 30-day money-back guarantee from its payment date.',
        ],
        [
            'q' => 'How do you keep my financial data secure?',
            'a' => 'We agree on a suitable way to exchange financial and payroll records during onboarding. Please do not send sensitive records through the public contact form. Ask us about the systems and controls used for your engagement before sharing access.',
        ],
        ['q' => 'Do you offer six-month and annual service?', 'a' => 'Yes. Our service terms are six months or one year. The scope, delivery schedule, payment timing, renewal terms and cancellation process are set out in your written agreement before you pay.'],
        ['q' => 'Do you provide payroll services?', 'a' => 'We offer payroll processing support, payroll record management and payroll-to-ledger reconciliation. The exact tasks and any payroll platform costs are specified in your proposal.'],
        ['q' => 'How much do your services cost?', 'a' => 'The six-month service is $649 total and the annual service is $999 total, in USD. Any additional work or payroll requirements are quoted separately and agreed before payment.'],
        ['q' => 'Can I get an invoice?', 'a' => 'Yes. We will provide an invoice when you ask for one. Contact customer support by email or phone to request it.'],
        ['q' => 'What happens if my payment is declined?', 'a' => 'A declined payment is not a completed charge. Contact customer support for the outstanding amount and available payment options; any service or late-payment consequences are governed by your written agreement.'],
        ['q' => 'What is your cancellation and refund policy?', 'a' => 'You can request cancellation at any time. Every payment is eligible for a full refund within 30 calendar days of that payment date, including annual payments and completed work. After 30 days, your written terms apply. See our Refund & Cancellation Policy.'],
        ['q' => 'Do you have a physical office?', 'a' => 'Our listed business address is 7410 N Hoyne Ave, Chicago, IL 60645. Services can be delivered remotely; contact us before visiting in person.'],
        ['q' => 'How do I contact customer support?', 'a' => 'Email customersupport@intuitbillings.com or call +1 (800) 986-5516 during the hours listed on our contact page.'],
    ],

    'industries' => [
        'Professional services', 'Trades &amp; contractors', 'E-commerce &amp; retail',
        'Restaurants &amp; food service', 'Healthcare practices', 'Real estate &amp; property management',
        'Nonprofits', 'Creative agencies',
    ],

    // --- Form handling -------------------------------------------------
    // Where inquiries go. Leave 'mail' on in production; leads are always
    // written to storage/leads.csv as a backup.
    'form' => [
        'to'          => 'customersupport@intuitbillings.com',
        'use_mail'    => true,  // set false on hosts without a configured MTA
        'log_to_csv'  => true,
        'min_seconds' => 3,     // reject submissions faster than a human can type
    ],

    // --- Legal / processor-review details --------------------------------
    // These feed the policy pages. Square's underwriting compares them with
    // your Square account, so they must match it exactly.
    'legal' => [
        'entity'         => 'Intuit Billings LLC',
        'state'          => 'Illinois',
        'governing_law'  => 'the State of Illinois',
        'effective_date' => 'December 3, 2026',
        'privacy_email'  => 'customersupport@intuitbillings.com',
        // What the client sees on their card statement — set this to match
        // the descriptor configured in your Square dashboard.
        'descriptor'     => 'INTUIT BILLINGS',
        'refund_days'    => 30,
        'notice_days'    => 30,
    ],

    // --- Square payments -----------------------------------------------
    // application_id and location_id are public (the browser needs them).
    // access_token is SECRET — set it in includes/config.local.php or as an
    // environment variable, never here, and never render it in a page.
    'square' => [
        'environment'    => 'sandbox',   // 'sandbox' while testing, 'production' when live
        'application_id' => '',
        'location_id'    => '',
        'access_token'   => '',
        'currency'       => 'USD',
        'country'        => 'US',
        'min_amount'     => 25,          // dollars; rejects typos and card-testing probes
        'max_amount'     => 25000,
    ],
];

/*
 * Local overrides and environment variables, so secrets never live in a file
 * that gets committed. Precedence: environment > config.local.php > the above.
 */
$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $overrides = require $local;
    if (is_array($overrides)) {
        $site = array_replace_recursive($site, $overrides);
    }
}

foreach ([
    'SQUARE_ENVIRONMENT'    => 'environment',
    'SQUARE_APPLICATION_ID' => 'application_id',
    'SQUARE_LOCATION_ID'    => 'location_id',
    'SQUARE_ACCESS_TOKEN'   => 'access_token',
] as $envName => $squareKey) {
    $envValue = getenv($envName);
    if (is_string($envValue) && $envValue !== '') {
        $site['square'][$squareKey] = $envValue;
    }
}

return $site;
