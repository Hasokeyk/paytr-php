<?php

	namespace Paytr;

	class PaytrRequest{
		public function send($url, $data){
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
			curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 20);
			$result = @curl_exec($ch);

			if(curl_errno($ch)){
				die("PAYTR connection error. err:".curl_error($ch));
			}

			curl_close($ch);

			return json_decode($result, 1);
		}
	}
