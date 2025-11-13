<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Paytr\Paytr;

// Mağaza bilgilerinizi girin
$merchant_id = 'XXXXXX';
$merchant_key = 'YYYYYYYYYYYYYY';
$merchant_salt = 'ZZZZZZZZZZZZZZ';

// 1. Paytr objesini oluşturun
$paytr = new Paytr($merchant_id, $merchant_key, $merchant_salt);

// 2. İade objesini alın
$refund = $paytr->refund();

// 3. İade bilgilerini hazırlayın
$data = [
    'merchant_oid' => 'SIPARIS1668520995', // İade edilecek siparişin ID'si
    'return_amount' => 100, // İade edilecek tutar (kuruş cinsinden)
];

// 4. İade işlemini yapın
$result = $refund->make($data);

// 5. Sonucu işleyin
if ($result['status'] == 'success') {
    echo 'İade başarılı!';
} else {
    echo 'İade başarısız: ' . $result['err_msg'];
}
