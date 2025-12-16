<?php
require __DIR__ . '/vendor/autoload.php';

use Smalot\PdfParser\Parser;

$files = glob(__DIR__ . '/reports/*.pdf');
$parser = new Parser();

foreach ($files as $file) {
    echo "Processing: " . basename($file) . "\n";
    $pdf = $parser->parseFile($file);
    $text = $pdf->getText();

    echo "--- RAW TEXT START ---\n";
    // Print first 500 chars to check format
    echo substr($text, 0, 1000) . "\n...";
    echo "\n--- RAW TEXT END ---\n";

    // Test P&L Logic
    if (strpos($file, 'ProfitandLoss') !== false) {
        echo "Testing P&L Regex:\n";
        $lines = explode("\n", $text);
        foreach ($lines as $line) {
            $line = trim($line);
            if (preg_match('/Total Operating Expenses\s*([\d,]+\.\d{2})/', $line, $matches)) {
                echo "MATCH matched Operating: " . $matches[1] . "\n";
            }
            if (preg_match('/Net Income\s*([-]?[\d,]+\.\d{2})/', $line, $matches)) {
                echo "MATCH matched Net Income: " . $matches[1] . "\n";
            }
        }
    }
}
