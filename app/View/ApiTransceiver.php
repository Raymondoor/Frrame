<?php declare(strict_types=1);
namespace App\View;
use App\Engine\Http\Request\RequestHeader;
use App\Engine\Http\Response;
class ApiTransceiver{
	private const int GZIP_THRESHOLD = 16 * 1024;
	/**
	 * Not used by the server, only client side.
	 * Represents a response the PHP application cannot control,
	 * such as a web-server-generated HTML 404 or 500 response.
	 */
	const int UNCAUGHT = -1;
	/** Correct data was returned. */
	const int SUCCESS = 0;
	/** Required request fields were empty. */
	const int REQ_EMPTY_DATA = 1;
	/** Request data could not be understood by domain logic. */
	const int REQ_INVALID_DATA = 2;
	/** A unique constraint prevented the operation. */
	const int REQ_UNIQUE_FAIL = 3;
	/** Part of the process failed. */
	const int PROCESS_ERROR = 4;
	/** The entire script failed. */
	const int SERVER_ERROR = 5;
	public function __construct(
		public Response $response,
		private RequestHeader $requestHeader,
	){}
	/**
	 * Respond to client with parameters in JSON format.
	 * @param 0|1|2|3|4|5 $code
	 * @param string $message
	 * @param array $data
	 * @param bool $gzip Whether to attempt gzip compression.
	 */
	public function respond(int $code, string $message = '', array $data = [], bool $gzip = false):Response{
		$this->response->header('Content-Type', 'application/json; charset=utf-8');
		$this->response->header('X-Api-Tranceiver', '1');
		$body = json_encode(
			['code' => $code, 'message' => $message, 'data' => $data],
			JSON_THROW_ON_ERROR
		);
		if($gzip){
			$this->response->header('Vary', 'Accept-Encoding');
			$compressed = $this->compress($body);
			if($compressed !== null){
				$body = $compressed;
				$this->response->header('Content-Encoding', 'gzip');
			}
		}
		$this->response->body($body);
		return $this->response;
	}
	/**
	 * Same envelope as respond(), but `data` streams from an iterable.
	 * Each yielded value becomes one element of the response's `data` array.
	 * @param 0|1|2|3|4|5 $code
	 * @param string $message
	 * @param iterable $data
	 * @param bool $gzip Whether to attempt gzip compression.
	 */
	public function respondStream(int $code, string $message, iterable $data, bool $gzip = false):Response{
		$this->response->header('Content-Type', 'application/json; charset=utf-8');
		$this->response->header('X-Api-Tranceiver', '1');
		$useGzip = $gzip
			&& $this->acceptsGzip()
			&& function_exists('deflate_init')
			&& function_exists('deflate_add');
		$context = null;
		if($useGzip){
			$context = deflate_init(
				ZLIB_ENCODING_GZIP,
				['level' => 6]
			);
			// Fall back to an uncompressed stream if initialization fails.
			if($context === false){
				$context = null;
				$useGzip = false;
			}
		}
		if($gzip){
			$this->response->header('Vary', 'Accept-Encoding');
		}
		if($useGzip){
			$this->response->header('Content-Encoding', 'gzip');
		}
		$this->response->body(function()use($code, $message, $data, $useGzip, $context){
			$prefix = json_encode(
				['code' => $code, 'message' => $message],
				JSON_THROW_ON_ERROR
			);
			$prefix = substr($prefix, 0, -1).',"data":[';
			$emit = static function(string $chunk):void{
				echo $chunk;
				if(ob_get_level() > 0){
					ob_flush();
				}
				flush();
			};
			$write = static function(string $chunk, int $mode = ZLIB_SYNC_FLUSH)use($context, $useGzip, $emit):void{
				if(!$useGzip){
					$emit($chunk);
					return;
				}
				$compressed = deflate_add($context, $chunk, $mode);
				if($compressed === false){
					throw new \RuntimeException(
						'Failed to compress API response.'
					);
				}
				if($compressed !== ''){
					$emit($compressed);
				}
			};
			$write($prefix);
			$first = true;
			foreach($data as $item){
				$chunk = ($first ? '' : ',').json_encode($item, JSON_THROW_ON_ERROR);
				$write($chunk);
				$first = false;
			}
			// Finish the JSON document and the gzip stream together.
			$write(']}', ZLIB_FINISH);
		});
		return $this->response;
	}
	/** Determine whether the client accepts gzip. */
	private function acceptsGzip():bool{
		$header = $this->requestHeader->getH('Accept-Encoding');
		if($header === null)return false;
		$qualities = [];
		foreach(explode(',', $header) as $encoding){
			$parts = array_map('trim', explode(';', $encoding));
			$name = strtolower(array_shift($parts));
			if($name === '')continue;
			$quality = 1.0;
			foreach($parts as $parameter){
				if(preg_match('/\Aq\s*=\s*(.+)\z/i', $parameter, $match)){
					$quality = is_numeric($match[1]) ? (float)$match[1] : 0.0;
					break;
				}
			}
			$qualities[$name] = max(0.0, min(1.0, $quality));
		}
		// An explicit gzip preference takes precedence over wildcard.
		$quality = $qualities['gzip'] ?? $qualities['*'] ?? 0.0;
		return $quality > 0;
	}
	/** Compress a complete response body. */
	private function compress(string $data):?string{
		if(strlen($data) < self::GZIP_THRESHOLD || !$this->acceptsGzip() || !function_exists('gzencode')){
			return null;
		}
		$compressed = gzencode($data, 6, FORCE_GZIP);
		return $compressed === false ? null : $compressed;
	}
}
