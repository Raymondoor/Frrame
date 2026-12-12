<?php declare(strict_types=1);
namespace App\Engine\Http\Request;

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
	public function __construct(RequestHeader $header){
		$this->raw = $this->readRaw();
		$this->query = is_array($_GET) ? $_GET : [];

		$this->form = $this->loadForm($header);
		$this->json = $this->loadJson($header);
		$this->files = $this->loadFiles($header);
	}
	/**
	 * Read the original request body.
	 * null means reading failed; '' means an empty body.
	 */
	private function readRaw():?string{
		$raw = file_get_contents('php://input');
		return $raw === false ? null : $raw;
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
