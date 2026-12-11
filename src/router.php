<?php
// php -S router. Static files (css, templates) are served directly;
// everything else goes through index.php.

// The Adwa CTF platform injects the real dynamic flag via FLAG/ADWA_FLAG/
// CHALLENGE_FLAG and/or a flagPath file.  Materialise it as /flag.txt when the
// filesystem is writable; otherwise TemplateLoader falls back to the env.
$__flag = getenv('FLAG');
if ($__flag === false) $__flag = getenv('ADWA_FLAG');
if ($__flag === false) $__flag = getenv('CHALLENGE_FLAG');
$__flag_files = ['/flag', '/flag.txt', '/app/flag.txt'];
$__have_flag = false;
foreach ($__flag_files as $__p) {
    if (is_file($__p)) { $__have_flag = true; break; }
}
if ($__flag !== false && $__flag !== '' && !$__have_flag) {
    @file_put_contents('/flag.txt', $__flag . "\n");
    @chmod('/flag.txt', 0644);
    $__have_flag = is_file('/flag.txt');
}
if (!is_file('/flag.txt') && is_file('/flag')) {
    @copy('/flag', '/flag.txt');
}
if (!is_file('/flag.txt') && is_file('/app/flag.txt')) {
    @copy('/app/flag.txt', '/flag.txt');
}
unset($__flag, $__flag_files, $__have_flag, $__p);

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
if ($path !== '/' && file_exists(__DIR__ . $path) && !is_dir(__DIR__ . $path)) {
    return false;
}
if (preg_match('#^/(index\.php)?$#', $path) || $path === '/') {
    require __DIR__ . '/index.php';
    return true;
}
http_response_code(404);
echo "not found";
