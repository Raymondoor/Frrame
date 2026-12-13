<?php declare(strict_types=1);
namespace App\Engine\Core;
final readonly class ExceptionHandler{
	public static function load(bool $prod = true):bool{
		if($prod){
			ob_start();
			set_error_handler(function(int $errno, string $errstr, string $errfile, int $errline):void{
				if(!(error_reporting() & $errno))return;
				throw new \ErrorException($errstr, 0, $errno, $errfile, $errline);
			});
			set_exception_handler(function(\Throwable $t):void{
				ob_end_clean();
				$log = '--- '.date('Y-m-d H:i:s').' Uncaught Error/Exception detected by ExceptionHandler ---'.PHP_EOL;
				$log .= get_class($t).' thrown at '.$t->getFile().':'.$t->getLine().PHP_EOL;
				$log .= 'Message: "'.$t->getMessage().'"'.PHP_EOL;
				$log .= 'Trace:'.PHP_EOL.$t->getTraceAsString().PHP_EOL;
				$log .= '------'.PHP_EOL.PHP_EOL;
				if(error_log($log, 3, __DIR__.'/../../../log/handler.log')){
					http_response_code(500);
				}else{
					http_response_code(503);
				}
				exit;
			});
		}
		return true;
	}
}
