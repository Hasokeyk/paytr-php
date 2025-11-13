<?php

	namespace Paytr\Modules;

	use Paytr\Paytr;
	use Paytr\PaytrRequest;
	use Paytr\PaymentInterface;

	class BankTransferIframe implements PaymentInterface{
		private $paytr;
		private $request;

		public function __construct(Paytr $paytr, PaytrRequest $request){
			$this->paytr   = $paytr;
			$this->request = $request;
		}

		public function run(array $data){
			$data['merchant_id']   = $this->paytr->get_merchant_id();
			$data['merchant_key']  = $this->paytr->get_merchant_key();
			$data['merchant_salt'] = $this->paytr->get_merchant_salt();
			$data['payment_type']  = 'eft'; // Set payment type to EFT

			$data['paytr_token'] = $this->paytr->generate_token($data);

			$result = $this->request->send(Paytr::API_URL, $data);

			if($result['status'] == 'success'){
				return $this->get_iframe($result['token']);
			}
			else{
				return $result;
			}
		}

		private function get_iframe($iframe_token){
			return '<iframe src="https://www.paytr.com/odeme/guvenli/'.$iframe_token.'" id="paytr_iframe" frameborder="0" scrolling="no" style="width: 100%; height: 600px;"></iframe>';
		}

		public function handle_callback($post_data){
			$hash = base64_encode(hash_hmac('sha256', $post_data['merchant_oid'].$this->paytr->get_merchant_salt().$post_data['status'].$post_data['total_amount'], $this->paytr->get_merchant_key(), true));

			if($hash != $post_data['hash']){
				return false;
			}

			return $post_data;
		}
	}
