<?php declare(strict_types=1);
namespace App\Engine\Http;
use App\Engine\Http\Request\RequestMethod;
use Attribute;
/**
 * No purpose attribute, solely for developpers to keep track of its used controller methods.
 */
#[Attribute]
final class RouteAttribute{
	public RequestMethod $method = RequestMethod::GET;
	public string $path = '/';
	public string $accept = 'text/html';
	public array $params = [];
	public function __construct(RequestMethod|string $method = RequestMethod::GET, string $path = '/', string $accept = 'text/html', array $params = []){
		if(is_string($method)){
			$method = RequestMethod::tryFrom(strtoupper($method));
			if($method === null)$method = RequestMethod::GET;
		}
		$this->method = $method;
		$this->path = $path;
		$this->accept = $accept;
		$this->params = $params;
	}
}
