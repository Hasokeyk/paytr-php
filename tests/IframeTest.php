<?php

	use Paytr\Modules\Iframe;
	use Paytr\Paytr;
	use Paytr\PaytrRequest;
	use PHPUnit\Framework\TestCase;

	class IframeTest extends TestCase{
		public function testRun(){
			$paytr   = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			$request = $this->createMock(PaytrRequest::class);

			$request->method('send')->willReturn([
				'status' => 'success',
				'token'  => 'iframe_token',
			]);

			$iframe = new Iframe($paytr, $request);

			$result = $iframe->run([
				'user_ip'        => '127.0.0.1',
				'merchant_oid'   => '123456',
				'email'          => 'test@example.com',
				'payment_amount' => 100,
				'currency'       => 'TRY',
			]);

			        $this->assertStringContainsString('<iframe src="https://www.paytr.com/odeme/guvenli/iframe_token"', $result);
			    }
			
			    public function testHandleCallback()
			    {
			        $paytr = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			        $request = $this->createMock(PaytrRequest::class);
			        $iframe = new Iframe($paytr, $request);
			
			        $post_data = [
			            'merchant_oid' => 'SIPARIS123',
			            'status' => 'success',
			            'total_amount' => 100,
			            'hash' => base64_encode(hash_hmac('sha256', 'SIPARIS123' . $paytr->get_merchant_salt() . 'success' . 100, $paytr->get_merchant_key(), true)),
			        ];
			
			        $this->assertEquals($post_data, $iframe->handle_callback($post_data));
			
			        $post_data['hash'] = 'invalid_hash';
			        $this->assertFalse($iframe->handle_callback($post_data));
			    }
			}
