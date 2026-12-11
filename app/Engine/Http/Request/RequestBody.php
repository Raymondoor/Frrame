<?php declare(strict_types=1);
namespace App\Engine\Http\Request;
final readonly class RequestBody{
	public function __construct(){}
	/** @var array<string,mixed> */
	public ?array $query;
	/** @var array<string,mixed> */
	public ?array $form;
	/** @var array<string,mixed> */
	public ?array $json;
	/** @var string */
	public ?string $raw;
	/** @var array<string,array{name:string,type:string,tmp_name:string,error:int,size:int}> Same shape as $_FILES; only ever populated on POST. */
	public ?array $files;
	public function load(RequestHeader $header):void{
		$this->loadRaw($header);
		$this->loadForm($header);
		$this->loadJson($header);
		$this->loadFiles($header);
		$this->query = $_GET;
	}
	private function loadRaw(RequestHeader $header):void{
		if(!isset($this->raw)){
			$this->raw = file_get_contents('php://input') ?? null;
		}
	}
	private function loadForm(RequestHeader $header):void{
		if($header->method === RequestMethod::POST){
			$this->form = $_POST ?? null;
		}elseif($header->containsH('Content-Type','application/x-www-form-urlencoded') && ($header->method !== RequestMethod::POST)){
			parse_str($this->raw, $data);
			$this->form = $data;
		}else{
			$this->form = null;
		}
	}
	private function loadJson(RequestHeader $header):void{
		if($header->containsH('Content-Type','application/json')){
			$data = json_decode($this->raw, true);
			if(is_array($data)){
				$this->json = $data;
			}
		}else{
			$this->json = null;
		}
	}
	private function loadFiles(RequestHeader $header):void{
		if($header->method === RequestMethod::POST){
			$this->files = $_FILES ?? null;
		}else{
			$this->files = null;
		}
	}
}
