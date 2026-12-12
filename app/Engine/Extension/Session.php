<?php declare(strict_types=1);
namespace App\Engine\Extension;
use App\Engine\Core\Ini;
/**
 * Session handler standing on top of `$_SESSION`
 * Avoids locking as much as it can
 */
final class Session{
	/**
	 * Duplicate of `$_SESSION`
	 * @var array<string,mixed>
	 */
	public static array $cache = [];
	public static bool $secure = false;
	protected static function startSafe():void{
		if(session_status() === PHP_SESSION_NONE){
			Ini::set('session.use_strict_mode', '1');
			Ini::set('session.cookie_httponly', '1');
			Ini::set('session.cookie_samesite', 'Lax');
			Ini::set('session.cookie_secure', self::$secure ? '1' : '0');
			session_start();
		}
	}
	protected static function close():void{
		session_write_close();
	}
	/**
	 * Duplicate to `self::$cache`.
	 */
	public static function load(bool $secure = false):void{
		self::$secure = $secure;
		self::startSafe();
		self::$cache = $_SESSION;
		self::close();
	}
	/**
     * Refresh cache and sync with `$_SESSION`
	 */
	public static function refresh():void{
		self::startSafe();
		self::$cache = $_SESSION;
		self::close();
	}
	public static function regenerateId(bool $deleteOld = true):bool{
		self::startSafe();
		$success = session_regenerate_id($deleteOld);
		if($success){
			self::$cache = $_SESSION;
		}
		self::close();
		return $success;
	}
	/**
	 * Retrieve value from cache
	 * @param string $key
	 * @param mixed $default fallback value
	 * @return mixed
	 */
	public static function get(string $key, mixed $default = null):mixed{
		return self::$cache[$key] ?? $default;
	}
	/**
	 * Retrieve value from the actual `$_SESSION` and update cache
	 * @param string $key
	 * @param mixed $default fallback value
	 * @return mixed
	 */
	public static function getFresh(string $key, mixed $default = null):mixed{
		self::startSafe();
		self::$cache = $_SESSION;
		$value = $_SESSION[$key] ?? $default;
		self::close();
		return $value;
	}
	/**
	 * Set a new value to both cache and `$_SESSION`
	 * @param string $key
	 * @param mixed $value
	 */
	public static function set(string $key, mixed $value):void{
		self::$cache[$key] = $value;
		self::startSafe();
		$_SESSION[$key] = $value;
		self::close();
	}
	/**
	 * Unset a value from both cache and `$_SESSION`
	 * @param string $key
	 */
	public static function unset(string $key):void{
		unset(self::$cache[$key]);
		self::startSafe();
		unset($_SESSION[$key]);
		self::close();
	}
}