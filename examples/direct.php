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

	// Test modunu aktif etmek için
	// $paytr->set_test_mode(true);

	// 2. PaytrFactory ile ödeme objesini oluşturun
	$payment = PaytrFactory::create('direct', $paytr);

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

		// Kart bilgileri (test modu aktif değilse gerçek kart bilgileri girilmelidir)
		'cc_owner'          => 'TEST',
		'card_number'       => '1111222233334444',
		'expiry_month'      => '12',
		'expiry_year'       => '29',
		'cvv'               => '123',
	];

	// 4. Ödeme işlemini başlatın
	$result = $payment->run($data);

	// 5. Sonucu işleyin
	$html = $payment->handle_3d_secure($result);

	if($html){
		echo $html;
	}
	elseif($result['status'] == 'success'){
		echo 'Ödeme başarılı!';
	}
	else{
		echo 'Ödeme başarısız: '.$result['reason'];
	}
