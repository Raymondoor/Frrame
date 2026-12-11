<?php declare(strict_types=1);
namespace App\Engine\Http\Request;
final readonly class RequestHeader{
	public function __construct(){}
	public ?RequestMethod $method;
	public ?string $uri;
	public ?string $protocol;
	/**
	 * @var string[]
	 */
	public array $fields;
	public function load():void{
		$this->loadMethod();
		$this->loadUri();
		$this->loadProtocol();
		$this->loadFields();
		$this->loadHelpers();
	}
	/**
	 * Value of `$_SERVER[$key]` or `null`
	 * @param string $key
	 * @return string|null
	 */
	public function server(string $key):string|null{
		return $_SERVER[$key] ?? null;
	}
	/**
	 * Returns HTTP request method
	 * @return string
	 */
	public function method():?RequestMethod{
		return $this->method ?? null;
	}
	/**
	 * Returns value of a given request header
	 * @param string $key
	 * @return mixed|string|null
	 */
	public function getH(string $key):string|null{
		// caps are irrelevant
		return $this->fields[strtolower($key)] ?? null;
	}
	/**
	 * Appended 'X-' to `RequestHeader::getH()`
	 * @param string $key
	 * @return string|null
	 */
	public function getXH(string $key):string|null{
		return $this->getH('X-'.$key);
	}
	/**
	 * Compare a given value to the value in header.
	 * @param string $key
	 * @param string $value
	 * @param bool $caseSensitive
	 * @return bool `true` if exact match
	 */
	public function isH(string $key, string $value, bool $caseSensitive = false):bool{
		$header = $this->getH($key);
		if($header === null){
			return false;
		}
		if($caseSensitive){
			return $header === $value;
		}
		return strtolower($header) === strtolower($value);
	}
	/**
	 * Compare a given value to the value in header.
	 * @param string $key
	 * @param string $value
	 * @param bool $caseSensitive
	 * @return bool `true` if exact or partial match
	 */
	public function containsH(string $key, string $value, bool $caseSensitive = false):bool{
		$header = $this->getH($key);
		if($header === null){
			return false;
		}
		if($caseSensitive){
			return str_contains($header, $value);
		}
		return str_contains(strtolower($header),strtolower($value));
	}
	private function loadMethod():void{
		if(!isset($this->method)){
			$this->method = RequestMethod::from($_SERVER['REQUEST_METHOD'] ?? 'GET');
		}
	}
	private function loadUri():void{
		if(!isset($this->uri)){
			$this->uri = $_SERVER['REQUEST_URI'] ?? null;
		}
	}
	private function loadProtocol():void{
		if(!isset($this->protocol)){
			$this->protocol = $_SERVER['SERVER_PROTOCOL'] ?? null;
		}
	}
	/**
	 * Get all headers from this current http request
	 * @author Ralph Khattar <ralph.khattar@gmail.com> (Original Author)
	 * @author Towa Okazaki <torhc17311@gmail.com> (Modifier)
	 * @see https://packagist.org/packages/ralouphie/getallheaders
	 * @license MIT
	 * @return string[]
	 */
	private function loadFields():void{
		if(isset($this->fields)){
			return;
		}
		$headers = []; // temp array
		$copy_server = [
			'CONTENT_TYPE'   => 'Content-Type',
			'CONTENT_LENGTH' => 'Content-Length',
			'CONTENT_MD5'    => 'Content-Md5',
		];
		foreach($_SERVER as $key => $value){
			if(str_starts_with($key,'HTTP_')){
				$key = substr($key, 5);
				if(!isset($copy_server[$key]) || !isset($_SERVER[$key])){
					$key = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', $key))));
					$headers[strtolower($key)] = $value;
				}
			} elseif(isset($copy_server[$key])){
				$headers[strtolower($copy_server[$key])] = $value;
			}
		}
		if(!isset($headers['Authorization'])){
			if(isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])){
				$headers['Authorization'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
			} elseif(isset($_SERVER['PHP_AUTH_USER'])){
				$basic_pass = isset($_SERVER['PHP_AUTH_PW']) ?? '';
				$headers['Authorization'] = 'Basic '.base64_encode($_SERVER['PHP_AUTH_USER'].':'.$basic_pass);
			} elseif(isset($_SERVER['PHP_AUTH_DIGEST'])){
				$headers['Authorization'] = $_SERVER['PHP_AUTH_DIGEST'];
			}
		}
		$this->fields = $headers;
	}
	private function loadHelpers():void{

	}
}