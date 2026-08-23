<?php

require 'vendor/autoload.php';

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

$writer = new Writer(
    new ImageRenderer(
        new RendererStyle(300)
    )
);

$qrContent = 'a1b2c3d4-e5f6-7890-abcd-ef1234567890';

try {
    $svg = $writer->writeString($qrContent, 'SVG');
    echo 'SVG OK: ' . strlen($svg) . ' bytes' . PHP_EOL;
    file_put_contents('test.svg', $svg);
    
    $png = $writer->writeString($qrContent, 'PNG');
    echo 'PNG OK: ' . strlen($png) . ' bytes' . PHP_EOL;
    file_put_contents('test.png', $png);
    
    echo "SUCCESS!\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}