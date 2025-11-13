<?php

	use Paytr\Modules\CardStorage;
	use Paytr\Paytr;
	use Paytr\PaytrRequest;
	use PHPUnit\Framework\TestCase;

	class CardStorageTest extends TestCase{
		private $paytr;
		private $request;
		private $card_storage;

		protected function setUp(): void{
			$this->paytr        = new Paytr('merchant_id', 'merchant_key', 'merchant_salt');
			$this->request      = $this->createMock(PaytrRequest::class);
			$this->card_storage = new CardStorage($this->paytr, $this->request);
		}

		public function testAddCard(){
			$this->request->expects($this->once())->method('send')->with('https://www.paytr.com/odeme/api/card/add')->willReturn([
					'status'     => 'success',
					'card_token' => 'test_card_token',
				]);

			$result = $this->card_storage->add_card([]);

			$this->assertEquals('success', $result['status']);
			$this->assertEquals('test_card_token', $result['card_token']);
		}

		public function testMakePayment(){
			$this->request->expects($this->once())->method('send')->with('https://www.paytr.com/odeme/api/card/payment')->willReturn([
					'status' => 'success',
				]);

			$result = $this->card_storage->make_payment([]);

			$this->assertEquals('success', $result['status']);
		}

		public function testGetCards(){
			$this->request->expects($this->once())->method('send')->with('https://www.paytr.com/odeme/api/card/list')->willReturn([
					'status' => 'success',
					'cards'  => [
						['card_token' => 'test_card_token_1'],
						['card_token' => 'test_card_token_2'],
					],
				]);

			$result = $this->card_storage->get_cards([]);

			$this->assertEquals('success', $result['status']);
			$this->assertCount(2, $result['cards']);
		}

		public function testDeleteCard(){
			$this->request->expects($this->once())->method('send')->with('https://www.paytr.com/odeme/api/card/delete')->willReturn([
					'status' => 'success',
				]);

			$result = $this->card_storage->delete_card([]);

			$this->assertEquals('success', $result['status']);
		}
	}
