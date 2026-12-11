<?php declare(strict_types=1);
namespace App\Engine\Http\Response;
final class ResponseHeader{
	/**
	 * @var array<string,string> HTTP response headers, key-value pairs
	 */
	public array $headers = [];
	public function set(string $key, string $value):void{
		$this->headers[$key] = $value;
	}
}