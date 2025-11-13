<?php

	use Paytr\Paytr;
	use Paytr\PaytrRequest;
	use PHPUnit\Framework\TestCase;

	class PaytrTest extends TestCase{
		public function testBinLookup(){
			$paytr = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');

			$request = $this->getMockBuilder(PaytrRequest::class)->onlyMethods(['send'])->getMock();

			$request->expects($this->once())->method('send')->with('https://www.paytr.com/odeme/api/bin-detail', $this->callback(function($data){
					$this->assertArrayHasKey('merchant_id', $data);
					$this->assertArrayHasKey('merchant_key', $data);
					$this->assertArrayHasKey('merchant_salt', $data);
					$this->assertArrayHasKey('bin_number', $data);
					$this->assertArrayHasKey('paytr_token', $data);
					return true;
				}))->willReturn([
					'status'       => 'success',
					'cardType'     => 'credit',
					'businessCard' => 'n',
					'bank'         => 'T.C. ZİRAAT BANKASI A.Ş.',
				]);

			$reflection       = new \ReflectionClass($paytr);
			$request_property = $reflection->getProperty('request');
			$request_property->setAccessible(true);
			$request_property->setValue($paytr, $request);

			$result = $paytr->bin_lookup('545616');

			$this->assertEquals('success', $result['status']);
			$this->assertEquals('credit', $result['cardType']);
		}
	}
