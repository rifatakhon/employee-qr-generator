<?php

// Include the QR code library
include "phpqrcode/qrlib.php";

// Base URL for employee profiles
$website = "https://example.com/";

// Output directory for QR codes
$outputDir = "qrcodes/";

$employeeIds = [
    835
];

$count = 0;

foreach($employeeIds as $id){

    // make 5 digit id
    $employeeId = str_pad($id, 5, "0", STR_PAD_LEFT);

    // employee url
    $url = $website . $employeeId;

    // output file
    $file = $outputDir . $employeeId . ".png";

    // generate QR
    QRcode::png($url, $file, QR_ECLEVEL_L, 6, 1); // small margin

    $count++; // increase counter
}

echo "Total QR Codes Generated: " . $count;