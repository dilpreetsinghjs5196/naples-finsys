<?php
require __DIR__ . '/vendor/autoload.php';

use Smalot\PdfParser\Parser;

$files = [
    'pl' => __DIR__ . '/reports/CSC Naples ProfitandLoss 10-31-2025.pdf',
    'bs' => __DIR__ . '/reports/CSC BalanceSheet (10-31-2025.pdf',
    'ap' => __DIR__ . '/reports/CSC Naples VendorBalanceDetailReport 11-30-2025.pdf'
];
$parser = new Parser();

foreach ($files as $key => $file) {
    if (!file_exists($file))
        continue;

    echo "\n\n=== ANALYZING: " . basename($file) . " ===\n";
    $pdf = $parser->parseFile($file);
    $text = $pdf->getText();

    if ($key == 'pl') {
        echo "[P&L DEBUG]\n";
        // Check for Operating Expenses lines
        if (preg_match_all('/(Total Operating Expenses.*?)([-\d,]+\.\d{2})/s', $text, $matches)) {
            print_r($matches);
        }
        // Check for Net Income
        if (preg_match_all('/(Net Income.*?)([-\d,]+\.\d{2})/s', $text, $matches)) {
            print_r($matches);
        }
    }

    if ($key == 'bs') {
        echo "[BS DEBUG]\n";
        // Look for Cash
        if (preg_match_all('/(Cash.*?)([-\d,]+\.\d{2})/i', $text, $matches)) {
            print_r($matches);
        }
    }

    if ($key == 'ap') {
        echo "[AP DEBUG - 'Build' Vendor]\n";
        // Dump the text around "Build"
        $pos = strpos($text, 'Build');
        if ($pos !== false) {
            echo substr($text, $pos, 800); // 800 chars context
        }
    }
}
