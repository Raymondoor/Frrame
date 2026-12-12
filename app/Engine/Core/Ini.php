<?php declare(strict_types=1);
namespace App\Engine\Core;
final readonly class Ini{
	/**
	 * Wrapper that just runs `ini_set()` underneath.
	 * Implemented to bring a unified communication point.
	 * @param string $option 
	 * @param string|int|float|bool|null $value
	 * @return string|bool the old value on success, false on failure.
	 */
	public static function set(string $option, string|int|float|bool|null $value):string|bool{
		return ini_set($option, $value);
	}
	public static function get(string $option):string|false{
		return ini_get($option);
	}
	public static function setErrorDisplay(bool $on = false):bool{
		if($on){
			self::set('display_errors', '1');
			self::set('display_startup_errors', '1');
		}else{
			self::set('display_errors', '0');
			self::set('display_startup_errors', '0');
		}
		return true;
	}
	public static function setErrorReporting(int|bool $level = false):bool{
		if($level === false){
			$level = 0;
		}
		if($level === true){
			$level = E_ALL;
		}
		error_reporting($level);
		return true;
	}
	public static function setTimezone(string $timezone = 'UTC'):bool{
		return date_default_timezone_set($timezone);
	}
}
