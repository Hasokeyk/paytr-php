<?php

	use Paytr\Modules\Direct;
	use Paytr\Paytr;
	use Paytr\PaytrRequest;
	use PHPUnit\Framework\TestCase;

	class DirectTest extends TestCase{
		public function testRun(){
			$paytr   = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			$request = $this->createMock(PaytrRequest::class);

			$request->method('send')->willReturn([
				'status' => 'success',
			]);

			$direct = new Direct($paytr, $request);

			$result = $direct->run([
				'user_ip'        => '127.0.0.1',
				'merchant_oid'   => '123456',
				'email'          => 'test@example.com',
				'payment_amount' => 100,
				'currency'       => 'TRY',
			]);

			$this->assertEquals('success', $result['status']);
		}

		public function testRunInTestMode(){
			$paytr = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			$paytr->set_test_mode(true);

			$request = $this->createMock(PaytrRequest::class);

			$request->method('send')->willReturnCallback(function($url, $data){
				$this->assertEquals('https://www.paytr.com/odeme', $url);
				$this->assertEquals('TEST', $data['cc_owner']);
				$this->assertEquals('1111222233334444', $data['card_number']);
				$this->assertEquals('12', $data['expiry_month']);
				$this->assertEquals('29', $data['expiry_year']);
				$this->assertEquals('123', $data['cvv']);
				return [
					'status' => 'success',
				];
			});

			$direct = new Direct($paytr, $request);

			$direct->run([
				'user_ip'        => '127.0.0.1',
				'merchant_oid'   => '123456',
				'email'          => 'test@example.com',
				'payment_amount' => 100,
				'currency'       => 'TRY',
			]);
		}

		public function testHandle3dSecure(){
			$paytr   = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			$request = $this->createMock(PaytrRequest::class);
			$direct  = new Direct($paytr, $request);

			$response = [
				'status' => '3d_secure',
				'html'   => base64_encode('<form>3d secure form</form>'),
			];

			$this->assertEquals('<form>3d secure form</form>', $direct->handle_3d_secure($response));

			$response = [
				'status' => 'success',
			];

			$this->assertFalse($direct->handle_3d_secure($response));
		}
	}
