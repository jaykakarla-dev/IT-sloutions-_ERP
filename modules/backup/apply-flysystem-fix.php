<?php

// Keep the bundled Flysystem 1.x path validation fix when Composer reinstalls it.
$path = __DIR__ . '/vendor/league/flysystem/src/Util.php';
$source = file_get_contents($path);
$old = 'if (preg_match(\'#\\p{C}+#u\', $path)) {';
$fixed = 'if (preg_match(\'#\\p{C}+#u\', $path) !== 0) {';
if (strpos($source, $fixed) !== false) {
    return;
}
if (substr_count($source, $old) !== 1) {
    throw new RuntimeException('Review the Flysystem path validator after updating the backup dependency.');
}
if (file_put_contents($path, str_replace($old, $fixed, $source)) === false) {
    throw new RuntimeException('Could not update the backup path validator.');
}
