<?php declare(strict_types=1);
namespace App\Engine\Http;
use App\Engine\Http\Request\RequestHeader;
use App\Engine\Http\Request\RequestBody;
final readonly class Request{
	public string $path;
	public RequestHeader $header;
	public RequestBody $body;
	public function __construct(RequestHeader $header, RequestBody $body){
		$this->header = $header;
		$this->body = $body;
	}
}
