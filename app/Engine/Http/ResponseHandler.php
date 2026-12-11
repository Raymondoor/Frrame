<?php declare(strict_types=1);
namespace App\Engine\Http;
final class ResponseHandler{
	public static function handle(mixed $response):void{
		if(is_string($response)){
			echo $response;
		}elseif($response instanceof Response){
			self::handleResponse($response);
		}
	}
	public static function handleResponse(Response $response):void{
		http_response_code($response->status);
		foreach($response->header->headers as $key => $value){
			header($key.': '.$value);
		}
		if(!is_null($response->body)){
			echo $response->body;
			return;
		}
		if(!is_null($response->bodyProc)){
			($response->bodyProc)();
			return;
		}
	}
}
