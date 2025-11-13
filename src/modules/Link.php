<?php

	namespace Paytr\Modules;

	use Paytr\Paytr;
	use Paytr\PaytrRequest;
	use Paytr\PaymentInterface;

	class Link implements PaymentInterface{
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
			$data['paytr_token']   = $this->paytr->generate_token($data);

			return $this->request->send('https://www.paytr.com/odeme/api/link/create', $data);
		}

		public function delete_link($link_id){
			$data['merchant_id']   = $this->paytr->get_merchant_id();
			$data['merchant_key']  = $this->paytr->get_merchant_key();
			$data['merchant_salt'] = $this->paytr->get_merchant_salt();
			$data['link_id']       = $link_id;
			$data['paytr_token']   = $this->paytr->generate_token($data);

			return $this->request->send('https://www.paytr.com/odeme/api/link/delete', $data);
		}

		public function handle_callback($post_data){
			$hash = base64_encode(hash_hmac('sha256', $post_data['merchant_oid'].$this->paytr->get_merchant_salt().$post_data['status'].$post_data['total_amount'], $this->paytr->get_merchant_key(), true));
			if($hash != $post_data['hash']){
				return false;
			}
			return $post_data;
		}
	}
