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
	$payment = PaytrFactory::create('direct', $paytr);

	// 3. Kart saklama objesini alın
	$card_storage = $payment->card_storage();

	// 4. Yeni kart ekleyin
	$add_card_data   = [
		'user_ip'      => '127.0.0.1',
		'email'        => 'test@example.com',
		'user_name'    => 'Test Kullanici',
		'user_address' => 'Test Adres',
		'user_phone'   => '5555555555',
		'cc_owner'     => 'TEST',
		'card_number'  => '1111222233334444',
		'expiry_month' => '12',
		'expiry_year'  => '29',
		'cvv'          => '123',
	];
	$add_card_result = $card_storage->add_card($add_card_data);

	if($add_card_result['status'] == 'success'){
		echo 'Kart başarıyla eklendi. Kart token: '.$add_card_result['card_token'].'<br>';
		$card_token = $add_card_result['card_token'];

		// 5. Kayıtlı kartları listeleyin
		$get_cards_data   = [
			'user_ip' => '127.0.0.1',
			'email'   => 'test@example.com',
		];
		$get_cards_result = $card_storage->get_cards($get_cards_data);

		if($get_cards_result['status'] == 'success'){
			echo 'Kayıtlı kartlar: <pre>'.print_r($get_cards_result['cards'], true).'</pre><br>';
		}
		else{
			echo 'Kartları listeleme başarısız: '.$get_cards_result['reason'].'<br>';
		}

		// 6. Kayıtlı kartla ödeme yapın
		$make_payment_data   = [
			'user_ip'        => '127.0.0.1',
			'merchant_oid'   => 'SIPARIS'.time(),
			'email'          => 'test@example.com',
			'payment_amount' => 100,
			'currency'       => 'TRY',
			'card_token'     => $card_token,
		];
		$make_payment_result = $card_storage->make_payment($make_payment_data);

		if($make_payment_result['status'] == 'success'){
			echo 'Kayıtlı kartla ödeme başarılı!<br>';
		}
		else{
			echo 'Kayıtlı kartla ödeme başarısız: '.$make_payment_result['reason'].'<br>';
		}

		// 7. Kayıtlı kartı silin
		$delete_card_data   = [
			'user_ip'    => '127.0.0.1',
			'email'      => 'test@example.com',
			'card_token' => $card_token,
		];
		$delete_card_result = $card_storage->delete_card($delete_card_data);

		if($delete_card_result['status'] == 'success'){
			echo 'Kart başarıyla silindi.<br>';
		}
		else{
			echo 'Kart silme başarısız: '.$delete_card_result['reason'].'<br>';
		}
	}
	else{
		echo 'Kart ekleme başarısız: '.$add_card_result['reason'].'<br>';
	}
