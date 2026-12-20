<?php
/**
 * ============================================================
 *  SITE CONFIGURATION — edit these values after uploading.
 *  This file is private: the includes/ folder is blocked from
 *  the web by includes/.htaccess.
 * ============================================================
 */
return [

    // ---- MySQL database (cPanel > MySQL Databases) ----------
    // cPanel adds your account name as a prefix, e.g. "abc123_hans".
    'db_host' => 'localhost',
    'db_name' => 'tcplckfa_hansdigital',
    'db_user' => 'tcplckfa_hansdigitaladmin',
    'db_pass' => 'Nd@QSKVh[Ssjv5oM',

    // ---- Email --------------------------------------------
    // Where new audit leads are sent (your inbox).
    'mail_to' => 'you@yourdomain.com.au',
    // Sender address. Must be an email account on THIS domain
    // (create it in cPanel > Email Accounts), or mail may be rejected.
    'mail_from'      => 'audit@hansdigital.com.au',
    'mail_from_name' => 'Hans Wickramasinghe',

    // ---- Other --------------------------------------------
    // Times in the admin area are shown in this time zone.
    'timezone' => 'Australia/Brisbane',

    // A long random string (40+ characters). Used to hash visitor
    // IP addresses for spam protection. Change it once, then leave it.
    'secret' => '0eb9b227f9b190dbdd45ea5e71f7f821e4f26596b44c1a88469e9b63a2abf6d7',

    // true shows PHP errors on screen. Keep false on the live site.
    'debug' => false,
];
