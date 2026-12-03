<?php
/**
 * Central site configuration. Edit this file to change business details,
 * services, pricing and FAQ copy — the pages read everything from here.
 */

$site = [
    'company' => [
        'name'        => 'Intuit Billings',
        'short_name'  => 'IB',
        'tagline'     => 'Clean books, closed on time, every month.',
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

    // Swap these for your real profile URLs.
    'social' => [
        'LinkedIn' => '#',
        'Google'   => '#',
        'Yelp'     => '#',
    ],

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
        ['value' => '10 days',  'label' => 'to close your books, every month'],
        ['value' => 'Flat fee', 'label' => 'agreed in writing before we start'],
        ['value' => '1 day',    'label' => 'to answer any email you send us'],
        ['value' => 'Flexible billing', 'label' => 'monthly plans and quoted annual options'],
    ],

    'services' => [
        [
            'slug'  => 'monthly-bookkeeping',
            'icon'  => 'ledger',
            'title' => 'Monthly Bookkeeping',
            'blurb' => 'Transaction categorization, general ledger reconciliation, and organized monthly financial records.',
            'points' => [
                'Bank, credit card and loan reconciliation',
                'Accounts payable and receivable tracking',
                'Chart of accounts built for your industry',
                'Monthly close checklist you can audit',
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
                'Monthly statement package',
                'Budget-to-actual variance reporting',
                'Class, location or project-level tracking',
                'Quarterly review call with your bookkeeper',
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

    // Placeholder pricing — replace with your own rates before launch.
    'pricing' => [
        [
            'name'     => 'Starter',
            'price'    => 299,
            'period'   => '/month',
            'best_for' => 'Sole proprietors and new LLCs',
            'features' => [
                'Up to 150 transactions / month',
                '2 bank or credit card accounts',
                'Monthly P&amp;L and balance sheet',
                'Email support, 1 business day',
                'Year-end CPA handoff package',
            ],
            'featured' => false,
        ],
        [
            'name'     => 'Growth',
            'price'    => 549,
            'period'   => '/month',
            'best_for' => 'Established businesses with a team',
            'features' => [
                'Up to 500 transactions / month',
                'Up to 6 financial accounts',
                'Full monthly statement package',
                'Accounts payable &amp; receivable',
                'Payroll reconciliation',
                'Quarterly review call',
            ],
            'featured' => true,
        ],
        [
            'name'     => 'Full-Service',
            'price'    => 949,
            'period'   => '/month',
            'best_for' => 'Multi-entity and multi-state operators',
            'features' => [
                'Unlimited transactions',
                'Unlimited accounts &amp; entities',
                'Sales tax filing included',
                'Class / project-level reporting',
                'Dedicated bookkeeper &amp; direct line',
                'Monthly review call',
            ],
            'featured' => false,
        ],
    ],

    'steps' => [
        ['title' => 'Free 30-minute call', 'body' => 'We look at your current file together, find what is broken, and tell you honestly whether you need us.'],
        ['title' => 'Clear proposal',   'body' => 'You get a written scope and pricing for the monthly or quoted annual arrangement you choose.'],
        ['title' => 'Onboarding in 7 days','body' => 'We take over your file, clean up the opening balances and set a close calendar you can plan around.'],
        ['title' => 'Books closed monthly','body' => 'Statements land by the 10th with a short note on what moved and what needs your attention.'],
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
            'title' => 'Founding-client pricing, held',
            'body'  => 'The rate you start on is the rate you keep. Our first clients get it locked for as long as they stay, which is the honest trade for joining early.',
        ],
        [
            'icon'  => 'shield',
            'title' => 'Choose a billing arrangement',
            'body'  => 'Choose a standard monthly plan or ask about a custom annual arrangement. We put the scope, price and cancellation terms in writing before you sign.',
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
            'a' => 'As long as you can get us bank statements and receipts, the books can be reconstructed — a file three years behind is still recoverable. Catch-up work is quoted separately from your monthly fee as a one-time flat amount, agreed before any work starts.',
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
            'a' => 'We do not require a long-term service contract. Standard monthly plans and quoted annual arrangements have different billing periods. You can request cancellation at any time; the effective date and any remaining balance are explained in your written terms. Every payment has a 30-day money-back guarantee from its payment date.',
        ],
        [
            'q' => 'How do you keep my financial data secure?',
            'a' => 'Bank connections are read-only, documents move through an encrypted client portal rather than email, every team member uses hardware two-factor authentication, and access is removed the day an engagement ends.',
        ],
        ['q' => 'Do you offer monthly and annual subscriptions?', 'a' => 'The published plans show monthly prices. Custom annual arrangements may be quoted separately. The subscription period, renewal terms and cancellation rules are set out in your written agreement before you pay.'],
        ['q' => 'Do you provide payroll services?', 'a' => 'We offer payroll processing support, payroll record management and payroll-to-ledger reconciliation. The exact tasks and any payroll platform costs are specified in your proposal.'],
        ['q' => 'How much do your services cost?', 'a' => 'Standard monthly plans are Starter $299, Growth $549 and Full-Service $949. Customized work, payroll requirements and annual arrangements are quoted based on scope; you receive the total before payment.'],
        ['q' => 'How will I receive my invoice?', 'a' => 'We provide an invoice or written billing document showing the services, amount due, currency and payment instructions. Contact support if you need another copy.'],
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
        'effective_date' => 'October 13, 2026',
        'privacy_email'  => 'customersupport@intuitbillings.com',
        // What the client sees on their card statement — set this to match
        // the descriptor configured in your Square dashboard.
        'descriptor'     => 'INTUIT BILLINGS',
        'refund_days'    => 14,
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
