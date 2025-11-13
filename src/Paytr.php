<?php

	namespace Paytr;

	class Paytr{
		const API_URL = 'https://www.paytr.com/odeme/api/get-token';

		private $merchant_id;
		private $merchant_key;
		private $merchant_salt;
		private $test_mode = false;
		private $request;

		public function __construct($merchant_id, $merchant_key, $merchant_salt){
			$this->merchant_id   = $merchant_id;
			$this->merchant_key  = $merchant_key;
			$this->merchant_salt = $merchant_salt;
			$this->request       = new PaytrRequest();
		}

		public function set_test_mode($test_mode){
			$this->test_mode = $test_mode;
		}

		public function get_test_mode(){
			return $this->test_mode;
		}

		public function get_merchant_id(){
			return $this->merchant_id;
		}

		public function get_merchant_key(){
			return $this->merchant_key;
		}

		public function get_merchant_salt(){
			return $this->merchant_salt;
		}

		public function generate_token(array $data){
			$hash_string = '';
			foreach($data as $key => $value){
				if($key !== 'paytr_token' && $key !== 'merchant_key' && $key !== 'merchant_salt'){
					$hash_string .= $value;
				}
			}
			return base64_encode(hash_hmac('sha256', $hash_string.$this->merchant_salt, $this->merchant_key, true));
		}

		public function bin_lookup($bin_number){
			$data = [
				'merchant_id'   => $this->get_merchant_id(),
				'merchant_key'  => $this->get_merchant_key(),
				'merchant_salt' => $this->get_merchant_salt(),
				'bin_number'    => $bin_number,
			];

			$data['paytr_token'] = $this->generate_token($data);

			return $this->request->send('https://www.paytr.com/odeme/api/bin-detail', $data);
		}

		public function refund(){
			return new \Paytr\Modules\Refund($this, $this->request);
		}

		public function payment_status(){
			return new \Paytr\Modules\PaymentStatus($this, $this->request);
		}

		public function bank_transfer_iframe(){
			return new \Paytr\Modules\BankTransferIframe($this, $this->request);
		}
	}
