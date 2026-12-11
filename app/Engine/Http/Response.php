<?php declare(strict_types=1);
namespace App\Engine\Http;
use App\Engine\Http\Response\ResponseHeader;
final class Response{
	public int $status = 200;
	public ResponseHeader $header;
	public ?string $body = null;
	public ?\Closure $bodyProc = null;
	public function __construct(){
		$this->header = new ResponseHeader();
	}
	public function status(int $status):self{
		$this->status = $status;
		return $this;
	}
	public function header(string $key, string $value):self{
		$this->header->set($key, $value);
		return $this;
	}
	public function body(string|\Closure $body):self{
		if(is_string($body)){
			$this->body = $body;
		}elseif($body instanceof \Closure){
			$this->bodyProc = $body;
		}
		return $this;
	}
}
