<?php

	namespace Paytr;

	use Paytr\Modules\Direct;
	use Paytr\Modules\Iframe;
	use Paytr\Modules\Link;

	class PaytrFactory{
		public static function create($method, Paytr $paytr){
			$request = new PaytrRequest();

			switch($method){
				case 'iframe':
					return new Iframe($paytr, $request);
				case 'direct':
					return new Direct($paytr, $request);
				case 'link':
					return new Link($paytr, $request);
				default:
					throw new \Exception('Invalid payment method.');
			}
		}
	}
