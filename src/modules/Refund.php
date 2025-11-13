<?php

	namespace Paytr\Modules;

	use Paytr\Paytr;
	use Paytr\PaytrRequest;

	class Refund{
		private $paytr;
		private $request;

		public function __construct(Paytr $paytr, PaytrRequest $request){
			$this->paytr   = $paytr;
			$this->request = $request;
		}

		public function make(array $data){
			$data['merchant_id']   = $this->paytr->get_merchant_id();
			$data['merchant_key']  = $this->paytr->get_merchant_key();
			$data['merchant_salt'] = $this->paytr->get_merchant_salt();

			$data['paytr_token'] = base64_encode(hash_hmac('sha256', $data['merchant_oid'].$data['return_amount'].$data['merchant_salt'], $data['merchant_key'], true));

			return $this->request->send('https://www.paytr.com/odeme/iade', $data);
		}
	}
