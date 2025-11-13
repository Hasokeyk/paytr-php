<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Paytr\Paytr;

// Mağaza bilgilerinizi girin
$merchant_id = 'XXXXXX';
$merchant_key = 'YYYYYYYYYYYYYY';
$merchant_salt = 'ZZZZZZZZZZZZZZ';

// 1. Paytr objesini oluşturun
$paytr = new Paytr($merchant_id, $merchant_key, $merchant_salt);

// 2. Durum sorgulama objesini alın
$payment_status = $paytr->payment_status();

// 3. Sorgulanacak siparişin ID'sini hazırlayın
$data = [
    'merchant_oid' => 'SIPARIS1668520995', // Durumu sorgulanacak siparişin ID'si
];

// 4. Durum sorgulama işlemini yapın
$result = $payment_status->get($data);

// 5. Sonucu işleyin
if ($result['status'] == 'success') {
    echo 'Durum sorgulama başarılı: <pre>' . print_r($result, true) . '</pre>';
} else {
    echo 'Durum sorgulama başarısız: ' . $result['err_msg'];
}
