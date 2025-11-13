<?php

	require_once __DIR__.'/../vendor/autoload.php';

	use Paytr\Paytr;

	// Mağaza bilgilerinizi girin
	$merchant_id   = 'XXXXXX';
	$merchant_key  = 'YYYYYYYYYYYYYY';
	$merchant_salt = 'ZZZZZZZZZZZZZZ';

	// 1. Paytr objesini oluşturun
	$paytr = new Paytr($merchant_id, $merchant_key, $merchant_salt);

	// 2. BIN numarasını girin
	$bin_number = '545616';

	// 3. BIN sorgulamasını yapın
	$result = $paytr->bin_lookup($bin_number);

	// 4. Sonucu işleyin
	if($result['status'] == 'success'){
		echo 'BIN sorgulama başarılı: <pre>'.print_r($result, true).'</pre>';
	}
	else{
		echo 'BIN sorgulama başarısız: '.$result['reason'];
	}
