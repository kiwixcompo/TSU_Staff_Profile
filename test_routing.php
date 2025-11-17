<?php
echo "<h1>Routing Test</h1>";
echo "<p><strong>Current URL:</strong> " . $_SERVER['REQUEST_URI'] . "</p>";
echo "<p><strong>Script Name:</strong> " . $_SERVER['SCRIPT_NAME'] . "</p>";
echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p><strong>Current Directory:</strong> " . __DIR__ . "</p>";

echo "<h2>Test Links:</h2>";
echo "<ul>";
echo "<li><a href='/tsu_spp/'>Root (should go to public/index.php)</a></li>";
echo "<li><a href='/tsu_spp/public/'>Public directory</a></li>";
echo "<li><a href='/tsu_spp/public/index.php'>Direct public/index.php</a></li>";
echo "<li><a href='/tsu_spp/public/direct_homepage.php'>Direct homepage</a></li>";
echo "<li><a href='/tsu_spp/debug_detailed.php'>Debug info</a></li>";
echo "</ul>";

echo "<h2>File Check:</h2>";
$files = [
    'public/index.php',
    'public/.htaccess', 
    '.htaccess',
    'app/Views/home/index.php'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "<p>✅ {$file} exists</p>";
    } else {
        echo "<p>❌ {$file} missing</p>";
    }
}
?>