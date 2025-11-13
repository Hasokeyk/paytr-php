<?php

	namespace Paytr;

	interface PaymentInterface{
		public function run(array $data);
	}
