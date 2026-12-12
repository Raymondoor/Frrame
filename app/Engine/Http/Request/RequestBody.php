<?php declare(strict_types=1);
namespace App\Engine\Http\Request;

use App\Engine\Core\Ini;

final readonly class RequestBody{
	/** @var array<string,mixed> */
	public array $query;
	/** @var array<string,mixed>|null */
	public ?array $form;
	/** @var array<string,mixed>|null */
	public ?array $json;
	public ?string $raw;
	/** @var array Same shape as $_FILES */
	public array $files;
	private const int MAX_BODY_SIZE = 1024 * 1024 * 120; // 120 MiB
	public function __construct(RequestHeader $header){
		$this->raw = $this->readRaw($header);
		$this->query = is_array($_GET) ? $_GET : [];
		$this->form = $this->loadForm($header);
		$this->json = $this->loadJson($header);
		$this->files = $this->loadFiles($header);
	}
	/**
	 * Read the original request body.
	 * null means reading failed; '' means an empty body.
	 */
	private function readRaw(RequestHeader $header):?string{
		$contentType = $header->getH('Content-Type') ?? '';
		if($header->method === RequestMethod::POST && stripos($contentType, 'multipart/form-data') === 0){
			return null;
		}
		$stream = fopen('php://input', 'rb');
		if($stream === false)return null;
		$raw = '';
		$total = 0;
		try{
			while(!feof($stream)){
				$remaining = self::MAX_BODY_SIZE - $total;
				$chunk = fread($stream, min(8192, $remaining + 1));
				if($chunk === false)return null;
				if($chunk === ''){
					if(feof($stream))break;
					return null;
				}
				$length = strlen($chunk);
				if($length > $remaining)return null;
				$raw .= $chunk;
				$total += $length;
			}
			return $raw;
		}finally{
			fclose($stream);
		}
	}
	private function loadForm(RequestHeader $header):?array{
		$contentType = $this->contentType($header);
		if($header->method === RequestMethod::POST){
			if($contentType === 'application/x-www-form-urlencoded' || $contentType === 'multipart/form-data'){
				return is_array($_POST) ? $_POST : [];
			}
			return null;
		}
		if($contentType === 'application/x-www-form-urlencoded'){
			parse_str($this->raw ?? '', $data);
			return $data;
		}
		return null;
	}
	private function loadJson(RequestHeader $header):?array{
		if($this->contentType($header) !== 'application/json'){
			return null;
		}
		$data = json_decode($this->raw ?? '', true);
		return is_array($data) ? $data : null;
	}
	private function loadFiles(RequestHeader $header):array{
		if($header->method !== RequestMethod::POST){
			return [];
		}
		return is_array($_FILES) ? $_FILES : [];
	}
	private function contentType(RequestHeader $header):?string{
		$value = $header->getH('Content-Type');
		if($value === null){
			return null;
		}
		return strtolower(trim(explode(';', $value, 2)[0]));
	}
}
