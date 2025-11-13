<?php

	namespace Paytr\Modules;

	use Paytr\Paytr;
	use Paytr\PaytrRequest;

	class CardStorage{
		private $paytr;
		private $request;

		public function __construct(Paytr $paytr, PaytrRequest $request){
			$this->paytr   = $paytr;
			$this->request = $request;
		}

		public function add_card(array $data){
			$data['merchant_id']   = $this->paytr->get_merchant_id();
			$data['merchant_key']  = $this->paytr->get_merchant_key();
			$data['merchant_salt'] = $this->paytr->get_merchant_salt();

			$data['paytr_token'] = $this->paytr->generate_token($data);

			return $this->request->send('https://www.paytr.com/odeme/api/card/add', $data);
		}

		public function make_payment(array $data){
			$data['merchant_id']   = $this->paytr->get_merchant_id();
			$data['merchant_key']  = $this->paytr->get_merchant_key();
			$data['merchant_salt'] = $this->paytr->get_merchant_salt();

			$data['paytr_token'] = $this->paytr->generate_token($data);

			return $this->request->send('https://www.paytr.com/odeme/api/card/payment', $data);
		}

		public function get_cards(array $data){
			$data['merchant_id']   = $this->paytr->get_merchant_id();
			$data['merchant_key']  = $this->paytr->get_merchant_key();
			$data['merchant_salt'] = $this->paytr->get_merchant_salt();

			$data['paytr_token'] = $this->paytr->generate_token($data);

			return $this->request->send('https://www.paytr.com/odeme/api/card/list', $data);
		}

		public function delete_card(array $data){
			$data['merchant_id']   = $this->paytr->get_merchant_id();
			$data['merchant_key']  = $this->paytr->get_merchant_key();
			$data['merchant_salt'] = $this->paytr->get_merchant_salt();

			$data['paytr_token'] = $this->paytr->generate_token($data);

			return $this->request->send('https://www.paytr.com/odeme/api/card/delete', $data);
		}
	}
