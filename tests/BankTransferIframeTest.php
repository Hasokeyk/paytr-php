<?php

	use Paytr\Modules\BankTransferIframe;
	use Paytr\Paytr;
	use Paytr\PaytrRequest;
	use PHPUnit\Framework\TestCase;

	class BankTransferIframeTest extends TestCase{
		public function testRun(){
			$paytr   = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			$request = $this->createMock(PaytrRequest::class);

			$request->expects($this->once())->method('send')->with('https://www.paytr.com/odeme/api/get-token', $this->callback(function($data){
					$this->assertArrayHasKey('merchant_id', $data);
					$this->assertArrayHasKey('merchant_key', $data);
					$this->assertArrayHasKey('merchant_salt', $data);
					$this->assertArrayHasKey('user_ip', $data);
					$this->assertArrayHasKey('merchant_oid', $data);
					$this->assertArrayHasKey('email', $data);
					$this->assertArrayHasKey('payment_amount', $data);
					$this->assertArrayHasKey('payment_type', $data);
					$this->assertEquals('eft', $data['payment_type']);
					$this->assertArrayHasKey('currency', $data);
					$this->assertArrayHasKey('paytr_token', $data);
					return true;
				}))->willReturn([
					'status' => 'success',
					'token'  => 'iframe_token',
				]);

			$bank_transfer_iframe = new BankTransferIframe($paytr, $request);

			$result = $bank_transfer_iframe->run([
				'user_ip'        => '127.0.0.1',
				'merchant_oid'   => '123456',
				'email'          => 'test@example.com',
				'payment_amount' => 100,
				'currency'       => 'TRY',
			]);

			$this->assertStringContainsString('<iframe src="https://www.paytr.com/odeme/guvenli/iframe_token"', $result);
		}

		public function testHandleCallback(){
			$paytr                = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			$request              = $this->createMock(PaytrRequest::class);
			$bank_transfer_iframe = new BankTransferIframe($paytr, $request);

			$post_data = [
				'merchant_oid' => 'SIPARIS123',
				'status'       => 'success',
				'total_amount' => 100,
				'hash'         => base64_encode(hash_hmac('sha256', 'SIPARIS123'.$paytr->get_merchant_salt().'success'. 100, $paytr->get_merchant_key(), true)),
			];

			$this->assertEquals($post_data, $bank_transfer_iframe->handle_callback($post_data));

			$post_data['hash'] = 'invalid_hash';
			$this->assertFalse($bank_transfer_iframe->handle_callback($post_data));
		}
	}
