<?php

	namespace Paytr\Modules;

	use Paytr\Paytr;
	use Paytr\PaytrRequest;
	use Paytr\PaymentInterface;

	use Paytr\Modules\CardStorage;

	class Direct implements PaymentInterface{

		private $paytr;
		private $request;

		public function __construct(Paytr $paytr, PaytrRequest $request){
			$this->paytr = $paytr;
			$this->request = $request;
		}

		public function run(array $data){

			if($this->paytr->get_test_mode()){
				$data = array_merge($data, [
					'cc_owner' => 'TEST',
					'card_number' => '1111222233334444',
					'expiry_month' => '12',
					'expiry_year' => '29',
					'cvv' => '123',
				]);
			}

			$data['merchant_id'] = $this->paytr->get_merchant_id();
			$data['merchant_key'] = $this->paytr->get_merchant_key();
			$data['merchant_salt'] = $this->paytr->get_merchant_salt();
			$data['paytr_token'] = $this->paytr->generate_token($data);

			return $this->request->send('https://www.paytr.com/odeme', $data);

		}


		public function handle_callback($post_data){
			$hash = base64_encode(hash_hmac('sha256', $post_data['merchant_oid'].$this->paytr->get_merchant_salt().$post_data['status'].$post_data['total_amount'], $this->paytr->get_merchant_key(), true));
			if($hash != $post_data['hash']){
				return false;
			}
			return $post_data;
		}


		public function handle_3d_secure($response){
			if(isset($response['status']) && $response['status'] == '3d_secure'){
				return base64_decode($response['html']);
			}
			return false;
		}

		public function card_storage(){
			return new CardStorage($this->paytr, $this->request);
		}

	}
