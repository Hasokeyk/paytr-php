<?php

	use Paytr\Modules\PaymentStatus;

	use Paytr\Paytr;

	use Paytr\PaytrRequest;

	use PHPUnit\Framework\TestCase;

	

	class PaymentStatusTest extends TestCase

	{

	    public function testGet()

	    {

	        $paytr = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');

	        $request = $this->createMock(PaytrRequest::class);

	

	        $request->expects($this->once())

	            ->method('send')

	            ->with('https://www.paytr.com/odeme/durum-sorgu', $this->callback(function ($data) {

	                $this->assertArrayHasKey('merchant_id', $data);

	                $this->assertArrayHasKey('merchant_key', $data);

	                $this->assertArrayHasKey('merchant_salt', $data);

	                $this->assertArrayHasKey('merchant_oid', $data);

	                $this->assertArrayHasKey('paytr_token', $data);

	                return true;

	            }))

	            ->willReturn([

	                'status' => 'success',

	                'odenen_tutar' => 100,

	            ]);

	

	        $payment_status = new PaymentStatus($paytr, $request);

	

	        $result = $payment_status->get([

	            'merchant_oid' => 'SIPARIS123',

	        ]);

	

	        $this->assertEquals('success', $result['status']);

	        $this->assertEquals(100, $result['odenen_tutar']);

	    }

	}
