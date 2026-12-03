<?php
/**
 * Copy this file to includes/config.local.php and fill in your Square keys.
 * config.local.php is gitignored and must never be committed or served.
 *
 * Find these in the Square Developer Dashboard (https://developer.squareup.com/apps):
 *   Application ID  — Credentials tab (starts sandbox-sq0idb-… or sq0idp-…)
 *   Access token    — Credentials tab (SECRET)
 *   Location ID     — Locations tab
 *
 * Use the Sandbox values first. Switch 'environment' to 'production' and swap in
 * the production credentials only once you have tested a sandbox payment.
 */

return [
    'square' => [
        'environment'    => 'sandbox',
        'application_id' => 'sandbox-sq0idb-REPLACE_ME',
        'location_id'    => 'REPLACE_ME',
        'access_token'   => 'EAAAl-REPLACE_ME',
    ],

    // Handy for local testing so inquiries do not try to send real mail:
    // 'form' => ['use_mail' => false],
];
