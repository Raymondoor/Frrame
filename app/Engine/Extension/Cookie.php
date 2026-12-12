<?php declare(strict_types=1);
namespace App\Engine\Extension;
use App\Engine\Core\Url;
/**
 * Thin wrapper over PHP's native cookie functions.
 */
final class Cookie{
	public static bool $secure = false;
	public static function get(string $key, ?string $default = null):?string{
		$value = $_COOKIE[$key] ?? null;
		return is_string($value) ? $value : $default;
	}
	public static function set(string $key, string $value, int $expiresSeconds, string $path = '/'):void{
		setcookie($key,$value,[
			'expires' => time()+$expiresSeconds,
			'path' => Url::home(true).$path,
			'httponly' => true,
			'samesite' => 'Lax',
			'secure' => self::$secure,
		]);
		$_COOKIE[$key] = $value;
	}
	/** `$path` must match whatever `set()` used for this key - a mismatched path leaves the original cookie behind as a distinct one. */
	public static function unset(string $key, string $path = '/'):void{
		setcookie($key,'',[
			'expires' => time()-3600,
			'path' => Url::home(true).$path,
			'httponly' => true,
			'samesite' => 'Lax',
			'secure' => self::$secure,
		]);
		unset($_COOKIE[$key]);
	}
}
