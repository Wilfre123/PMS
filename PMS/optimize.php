<?php
require __DIR__ . '/vendor/autoload.php';

use MatthiasMullie\Minify;

$spinner = ['|', '/', '-', '\\'];
echo "⏳ Optimizing files ";
for ($i = 0; $i < 8; $i++) {
    echo "\r⏳ Optimizing files " . $spinner[$i % count($spinner)];
    usleep(200000); 
}
echo "\r⏳ Optimizing files... Done!\n";

$css = new Minify\CSS(__DIR__ . '/css/uikit.css');
$css->minify(__DIR__ . '/css/uikit.min.css');

$js = new Minify\JS(__DIR__ . '/js/uikit.js');
$js->minify(__DIR__ . '/js/uikit.min.js');

sleep(1);
echo "✅ Minification complete.\n";
