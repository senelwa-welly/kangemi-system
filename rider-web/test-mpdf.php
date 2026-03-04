<?php
require __DIR__ . '/vendor/autoload.php'; // path must match

$mpdf = new \Mpdf\Mpdf();
$mpdf->WriteHTML('<h1>MPDF Works!</h1>');
$mpdf->Output();
