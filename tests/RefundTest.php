<?php

	use Paytr\Modules\Refund;
	use Paytr\Paytr;
	use Paytr\PaytrRequest;
	use PHPUnit\Framework\TestCase;

	class RefundTest extends TestCase{
		public function testMake(){
			$paytr   = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			$request = $this->createMock(PaytrRequest::class);

			$request->expects($this->once())->method('send')->with('https://www.paytr.com/odeme/iade', $this->callback(function($data){
					$this->assertArrayHasKey('merchant_id', $data);
					$this->assertArrayHasKey('merchant_key', $data);
					$this->assertArrayHasKey('merchant_salt', $data);
					$this->assertArrayHasKey('merchant_oid', $data);
					$this->assertArrayHasKey('return_amount', $data);
					$this->assertArrayHasKey('paytr_token', $data);
					return true;
				}))->willReturn([
					'status' => 'success',
				]);

			$refund = new Refund($paytr, $request);

			$result = $refund->make([
				'merchant_oid'  => 'SIPARIS123',
				'return_amount' => 100,
			]);

			$this->assertEquals('success', $result['status']);
		}
	}
