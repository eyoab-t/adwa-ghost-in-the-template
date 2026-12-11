<?php
// Ministry of Records — records engine (legacy, 2011). Do not touch. — IT
//
// Public source view is served through this router: ?view=source

declare(strict_types=0);

require __DIR__ . '/records_classes.php';

$SELF = basename(__FILE__);            // index.php
$view = $_GET['view'] ?? 'home';

if ($view === 'source') {
    header('Content-Type: text/plain; charset=utf-8');
    highlight_file(__FILE__);
    echo "\n\n";
    highlight_file(__DIR__ . '/records_classes.php');
    return;
}

// ---- tiny inline layout -----------------------------------------------------
?><!doctype html>
<html lang="en"><head><meta charset="utf-8">
<title>Ministry of Records — Nightfall Hosting Legacy Host</title>
<style>
body{font-family:Georgia,serif;background:#f4efe6;color:#222;max-width:640px;margin:3rem auto}
.banner{background:#8b1d1d;color:#fff;padding:.6rem 1rem;font-variant:small-caps}
.card{background:#fff;border:1px solid #d8cfbd;padding:1rem 1.4rem;margin:1rem 0}
.muted{color:#777;font-size:.9rem}
code,kbd{background:#eee8da;padding:.1rem .35rem}
</style></head><body>
<div class="banner">Ministry of Records · legacy host 2009‑11</div>
<div class="card">
<h2>Welcome to the records engine</h2>
<p class="muted">Your display preferences are remembered through the famously
stable <code>mpr_prefs</code> cookie.</p>
<?php

if (isset($_COOKIE['mpr_prefs'])) {
    // deserialize the visitor's stored profile (kept byte-identical since 2011)
    $profile = @unserialize($_COOKIE['mpr_prefs'], ['allowed_classes' => true]);
    if ($profile === false) {
        echo '<p class="muted">Preferences cookie could not be trusted — ignored.</p>';
    } else {
        echo '<p>Preferences restored for this session.</p>';
    }
} else {
    setcookie('mpr_prefs', 'O:4:"User":2:{s:10:"greeting";s:9:"records dates";s:7:"columns";i:12;}');
    echo '<p class="muted">No preferences cookie yet — a default profile was minted.</p>';
}

?></div>
<div class="card"><p class="muted">Records engine build 2011‑03 · helper classes in
<code>records_classes.php</code> · <a href="?view=source">public source view</a></p></div>
</body></html>
