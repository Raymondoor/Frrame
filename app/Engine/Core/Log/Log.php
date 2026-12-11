<?php declare(strict_types=1);
namespace App\Engine\Core\Log;
use DateTimeImmutable;
use DateTimeInterface;
use App\Engine\Core\Env;
use App\Engine\Core\Path;
/**
 * Writes JSON log lines to `log/{scope}.log`.
 */
class Log{
    public static string $path = '';
    /**
     * @param string $path Log scope directory.
     * @param bool $force runs `mkdir` to specified path if `true`
     */
    public static function setPath(string $path, bool $force = false):bool{
        if(!is_dir($path) && $force){
            mkdir($path, 0755, true);
        }
        self::$path = $path;
        return true;
    }
	/**
	 * Appends one JSON record to `{Log::$path}/{$scope}.log` via `error_log()`.
	 */
	public static function log(string $scope, string $channel, LogLevel $logLevel, string $message, array $context = [], array $extra = []):bool{
		$record = [
			'datetime' => (new DateTimeImmutable('now'))->format(DateTimeInterface::RFC3339_EXTENDED),
			'channel' => $channel,
			'level' => $logLevel->value, // not from psr3 or monolog, my implementation
			'level_name' => $logLevel->name, // not from psr3 or monolog, my implementation
			'message' => $message,
			'context' => (object)$context,
			'exta' => (object)$extra
		];
		$recordString = json_encode($record,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
		if($recordString === false)return false;
		return error_log($recordString.PHP_EOL,3,self::$path.'/'.$scope.'.log');
	}
	/**
	 * Logs to `log/app.log` at the level named by the method (DEBUG/INFO/...).
	 */
	public static function debug(string $channel, string $message, array $context = [], array $extra = []):bool{
		return self::log('app', $channel, LogLevel::DEBUG, $message, $context, $extra);
	}
	public static function info(string $channel, string $message, array $context = [], array $extra = []):bool{
		return self::log('app', $channel, LogLevel::INFO, $message, $context, $extra);
	}
	/**
	 * Logs at `LogLevel::WARNING`, not `NOTICE`.
	 */
	public static function notice(string $channel, string $message, array $context = [], array $extra = []):bool{
		return self::log('app', $channel, LogLevel::WARNING, $message, $context, $extra);
	}
	public static function warning(string $channel, string $message, array $context = [], array $extra = []):bool{
		return self::log('app', $channel, LogLevel::WARNING, $message, $context, $extra);
	}
	public static function error(string $channel, string $message, array $context = [], array $extra = []):bool{
		return self::log('app', $channel, LogLevel::ERROR, $message, $context, $extra);
	}
	public static function critical(string $channel, string $message, array $context = [], array $extra = []):bool{
		return self::log('app', $channel, LogLevel::CRITICAL, $message, $context, $extra);
	}
	public static function alert(string $channel, string $message, array $context = [], array $extra = []):bool{
		return self::log('app', $channel, LogLevel::ALERT, $message, $context, $extra);
	}
	public static function emergency(string $channel, string $message, array $context = [], array $extra = []):bool{
		return self::log('app', $channel, LogLevel::EMERGENCY, $message, $context, $extra);
	}
}