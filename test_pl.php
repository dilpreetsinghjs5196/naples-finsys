<?php
require __DIR__ . '/vendor/autoload.php';

use Smalot\PdfParser\Parser;

// Target specific P&L file
$file = __DIR__ . '/reports/CSC Naples ProfitandLoss 10-31-2025.pdf';
$parser = new Parser();

if (file_exists($file)) {
    echo "Processing P&L: " . basename($file) . "\n";
    $pdf = $parser->parseFile($file);
    $text = $pdf->getText();

    echo "--- RAW P&L TEXT START ---\n";
    echo $text;
    echo "\n--- RAW P&L TEXT END ---\n";
} else {
    echo "File not found: $file\n";
}
