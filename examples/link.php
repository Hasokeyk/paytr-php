<?php

	require_once __DIR__.'/../vendor/autoload.php';

	use Paytr\Paytr;
	use Paytr\PaytrFactory;

	// Mağaza bilgilerinizi girin
	$merchant_id   = 'XXXXXX';
	$merchant_key  = 'YYYYYYYYYYYYYY';
	$merchant_salt = 'ZZZZZZZZZZZZZZ';

	// 1. Paytr objesini oluşturun
	$paytr = new Paytr($merchant_id, $merchant_key, $merchant_salt);

	// 2. PaytrFactory ile ödeme objesini oluşturun
	$payment = PaytrFactory::create('link', $paytr);

	// 3. Ödeme bilgilerini hazırlayın
	$data = [
		'user_ip'           => '127.0.0.1', // Müşterinin IP adresi
		'merchant_oid'      => 'SIPARIS'.time(), // Sipariş ID'si
		'email'             => 'test@example.com', // Müşterinin e-posta adresi
		'payment_amount'    => 100, // Ödenecek tutar (kuruş cinsinden)
		'currency'          => 'TRY', // Para birimi
		'user_basket'       => base64_encode(json_encode([ // Sepet bilgileri
		                                                   ['Urun 1', '100.00', 1],
		])),
		'user_name'         => 'Test Kullanici', // Müşterinin adı
		'user_address'      => 'Test Adres', // Müşterinin adresi
		'user_phone'        => '5555555555', // Müşterinin telefonu
		'merchant_ok_url'   => 'http://localhost/examples/callback.php', // Başarılı ödeme sonrası yönlendirilecek sayfa
		'merchant_fail_url' => 'http://localhost/examples/callback.php', // Başarısız ödeme sonrası yönlendirilecek sayfa
		'debug_on'          => 1, // Hata ayıklama modu
		'lang'              => 'tr', // Dil
	];

	// 4. Ödeme linkini oluşturun
	$result = $payment->run($data);

	// 5. Sonucu işleyin
	if($result['status'] == 'success'){
		echo 'Ödeme linki: '.$result['link'];
	}
	else{
		echo 'Link oluşturma başarısız: '.$result['reason'];
	}
