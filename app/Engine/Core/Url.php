<?php declare(strict_types=1);
namespace App\Engine\Core;
final class Url{
	public static string $homeUrl;
	public static function load(string $homeUrl):bool{
		self::$homeUrl = $homeUrl;
		return true;
	}
	/**
	 * @param bool $path `true` if you only want the url path
	 * @return string
	 */
	public static function home(bool $path = false):string{
		return $path ? (parse_url(self::$homeUrl, PHP_URL_PATH) ?: '') : self::$homeUrl;
	}
	public static function domain():string{
		return parse_url(self::$homeUrl, PHP_URL_HOST) ?: '';
	}
}
