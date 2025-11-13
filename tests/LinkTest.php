<?php

	use Paytr\Modules\Link;
	use Paytr\Paytr;
	use Paytr\PaytrRequest;
	use PHPUnit\Framework\TestCase;

	class LinkTest extends TestCase{
		public function testRun(){
			$paytr   = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			$request = $this->createMock(PaytrRequest::class);

			$request->method('send')->willReturn([
				'status' => 'success',
				'link'   => 'https://www.paytr.com/odeme/api/link/123456',
			]);

			$link = new Link($paytr, $request);

			$result = $link->run([
				'user_ip'        => '127.0.0.1',
				'merchant_oid'   => '123456',
				'email'          => 'test@example.com',
				'payment_amount' => 100,
				'currency'       => 'TRY',
			]);

			$this->assertEquals('success', $result['status']);
			$this->assertEquals('https://www.paytr.com/odeme/api/link/123456', $result['link']);
		}

		public function testHandleCallback()
		{
			$paytr = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			$request = $this->createMock(PaytrRequest::class);
			$link = new Link($paytr, $request);

			$post_data = [
				'merchant_oid' => 'SIPARIS123',
				'status' => 'success',
				'total_amount' => 100,
				'hash' => base64_encode(hash_hmac('sha256', 'SIPARIS123' . $paytr->get_merchant_salt() . 'success' . 100, $paytr->get_merchant_key(), true)),
			];

			$this->assertEquals($post_data, $link->handle_callback($post_data));

			$post_data['hash'] = 'invalid_hash';
			$this->assertFalse($link->handle_callback($post_data));
		}
	}
