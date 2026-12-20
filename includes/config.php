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
    'db_name' => 'cpaneluser_hans',
    'db_user' => 'cpaneluser_hansuser',
    'db_pass' => 'PUT-YOUR-DATABASE-PASSWORD-HERE',

    // ---- Email --------------------------------------------
    // Where new audit leads are sent (your inbox).
    'mail_to' => 'you@yourdomain.com.au',
    // Sender address. Must be an email account on THIS domain
    // (create it in cPanel > Email Accounts), or mail may be rejected.
    'mail_from'      => 'audit@yourdomain.com.au',
    'mail_from_name' => 'Hans Wickramasinghe',

    // ---- Other --------------------------------------------
    // Times in the admin area are shown in this time zone.
    'timezone' => 'Australia/Brisbane',

    // A long random string (40+ characters). Used to hash visitor
    // IP addresses for spam protection. Change it once, then leave it.
    'secret' => 'CHANGE-ME-to-a-long-random-string-0123456789abcdef',

    // true shows PHP errors on screen. Keep false on the live site.
    'debug' => false,
];
