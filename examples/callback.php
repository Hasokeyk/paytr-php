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

	// Direkt API callback'i için

	$direct_payment = PaytrFactory::create('direct', $paytr);

	$callback_data = $direct_payment->handle_callback($_POST);

	

	if (!$callback_data) {

	    // Link API callback'i için

	    $link_payment = PaytrFactory::create('link', $paytr);

	    $callback_data = $link_payment->handle_callback($_POST);

	}

	

	if (!$callback_data) {

	

	    // Iframe API callback'i için

	

	    $iframe_payment = PaytrFactory::create('iframe', $paytr);

	

	    $callback_data = $iframe_payment->handle_callback($_POST);

	

	}

	

	

	

	if (!$callback_data) {

	

	    // Havale/EFT iFrame API callback'i için

	

	    $bank_transfer_iframe_payment = $paytr->bank_transfer_iframe();

	

	    $callback_data = $bank_transfer_iframe_payment->handle_callback($_POST);

	

	}

	

	

	

	if (!$callback_data) {

	

	    die('OK'); // Geçersiz callback

	

	}

	if($callback_data['status'] == 'success'){
		// Ödeme başarılı
		// Siparişi onaylayın
		// ...
	}
	else{
		// Ödeme başarısız
		// Siparişi iptal edin
		// ...
	}

	// PayTR'a "OK" yanıtı gönderin
	echo 'OK';
