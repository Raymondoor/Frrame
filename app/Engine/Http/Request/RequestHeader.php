<?php declare(strict_types=1);
namespace App\Engine\Http\Request;
final readonly class RequestHeader{
	public ?RequestMethod $method;
	public ?string $uri;
	public ?string $protocol;
	/** @var string[] */
	public array $fields;
	public function __construct(){
		$this->loadMethod();
		$this->loadUri();
		$this->loadProtocol();
		$this->loadFields();
	}
	/**
	 * Value of `$_SERVER[$key]` or `null`
	 * @param string $key
	 * @return ?string
	 */
	public function server(string $key):?string{
		$val = $_SERVER[$key] ?? null;
		return is_string($val) ? $val : null;
	}
	/**
	 * Returns HTTP request method
	 * @return string
	 */
	public function method():?RequestMethod{
		return $this->method;
	}
	/**
	 * Returns value of a given request header
	 * @param string $key
	 * @return ?string
	 */
	public function getH(string $key):?string{
		// caps are irrelevant
		return $this->fields[strtolower($key)] ?? null;
	}
	/**
	 * Appended 'X-' to `RequestHeader::getH()`
	 * @param string $key
	 * @return ?string
	 */
	public function getXH(string $key):?string{
		return $this->getH('X-'.$key);
	}
	/**
	 * Compare a given value to the value in header.
	 * @param string $key
	 * @param string $value
	 * @param bool $caseSensitive
	 * @return bool `true` if exact match
	 */
	public function isH(string $key, string $value, bool $caseSensitive = true):bool{
		$header = $this->getH($key);
		if($header === null)return false;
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
	public function containsH(string $key, string $value, bool $caseSensitive = true):bool{
		$header = $this->getH($key);
		if($header === null)return false;
		if($caseSensitive){
			return str_contains($header, $value);
		}
		return str_contains(strtolower($header),strtolower($value));
	}
	private function loadMethod():void{
		$method = strtoupper($this->server('REQUEST_METHOD') ?? 'GET');
    	$this->method = RequestMethod::tryFrom($method);
	}
	private function loadUri():void{
		$this->uri = $this->server('REQUEST_URI');
	}
	private function loadProtocol():void{
		$this->protocol = $this->server('SERVER_PROTOCOL');
	}
	/**
	 * Get all headers from this current http request
	 * @author Ralph Khattar <ralph.khattar@gmail.com> (Original Author)
	 * @author Raymondoor <torhc17311@gmail.com> (Modifier)
	 * @see https://packagist.org/packages/ralouphie/getallheaders
	 * @license MIT
	 */
	private function loadFields():void{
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
					if(is_string($value)){
						$headers[strtolower($key)] = $value;
					}
				}
			}elseif(isset($copy_server[$key]) && is_string($value)){
				$headers[strtolower($copy_server[$key])] = $value;
			}
		}
		if(!isset($headers['authorization'])){
			if(is_string($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? null)){
				$headers['authorization'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
			}elseif(is_string($_SERVER['PHP_AUTH_USER'] ?? null)){
				$basic_pass = $_SERVER['PHP_AUTH_PW'] ?? '';
				$headers['authorization'] = 'Basic '.base64_encode($_SERVER['PHP_AUTH_USER'].':'.$basic_pass);
			}elseif(is_string($_SERVER['PHP_AUTH_DIGEST'] ?? null)){
				$headers['authorization'] = $_SERVER['PHP_AUTH_DIGEST'];
			}
		}
		$this->fields = $headers;
	}
}
