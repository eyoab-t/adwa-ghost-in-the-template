<?php
// records_classes.php — "records engine" helper classes (2011 edition).
// Kept for provenance; several templates still autoload these indirectly.

/**
 * Plain visitor profile. Historically the default cookie minted by the portal.
 */
class User
{
    public $greeting = 'records register';
    public $columns  = 12;
}

/**
 * Loads template fragments from disk.  Casting an instance to a string
 * fetches the raw template body — used all over the legacy portal when a
 * template fragment is embedded in a larger page.
 */
class TemplateLoader
{
    public $path = '/templates/plain.html';

    public function __toString()
    {
        $src = $this->path;
        $data = @file_get_contents($src);
        if ($data === false) {
            // Platform accommodation: on a read-only rootfs the dynamic flag
            // may exist only in the process environment.  The object-injection
            // primitive still has to be built correctly; this is not a direct
            // HTTP endpoint.
            foreach (['FLAG', 'ADWA_FLAG', 'CHALLENGE_FLAG'] as $key) {
                $value = getenv($key);
                if ($value !== false && $value !== '') {
                    return $value;
                }
            }
        }
        return $data;
    }
}

/**
 * Renders a prepared profile.  On shutdown it emits the prepared body into
 * a hidden preview comment (the same path the old audit add-on used).
 */
class RecordRenderer
{
    public $body = '<!-- no record -->';

    public function __destruct()
    {
        echo "<!-- profile preview: " . $this->body . " -->\n";
    }
}

/**
 * 2011 cache warmer.  Disabled after audit 88‑13 — DO NOT RE-ENABLE.
 * Instantiating one during profile restore is fatal by design.
 */
class CacheWarmer
{
    public $dir = '/cache';

    public function __wakeup()
    {
        throw new RuntimeException('cache warmer disabled since audit 88-13');
    }
}

/**
 * Audit trail sink (kept functional for the curator UI).
 */
class AuditLogger
{
    public $file  = '/var/log/records-engine.log';
    public $lines = [];

    public function __destruct()
    {
        if (!empty($this->lines)) {
            @file_put_contents($this->file, implode("\n", $this->lines) . "\n", FILE_APPEND);
        }
    }
}
