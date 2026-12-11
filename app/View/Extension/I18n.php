<?php declare(strict_types=1);
namespace App\View\Extension;
use App\Engine\Core\Env;
use App\Engine\Core\Path;
use App\Engine\Extension\Session;
/**
 * I18n Internationalization Component
 */
class I18n{
	/**
	 * Bump manually whenever a `resource/i18n/**` file changes.
	 */
	public const string VERSION = '2';
	/**
	 * @var array<string, array<string, string>>
	 */
	public static array $translations = [];
	public static ?string $language = null;
	public static ?string $directory = null;
	public static string $interpolationStart = '{';
	public static string $interpolationEnd = '}';
	public static function setDir(?string $dir = null):void{
		if(!is_null($dir)){
			self::$directory = $dir;
		}else{
			self::$directory = Path::resource().'/i18n/';
		}
	}
	/**
	 * Sets the active language; falls back to the session's stored choice, then the `APP_LOCALE` env var, if $language is null.
	 * $sessionKey is separate per area (e.g. `locale` for public, `admin_locale` for member/staff) so one area's
	 * choice never overrides the other's.
	 */
	public static function setLanguage(?string $language = null, string $sessionKey = 'locale'):void{
		if(!is_null($language)){
			self::$language = $language;
		}else{
			self::$language = Session::get($sessionKey, Env::get('APP_LOCALE'));
		}
	}
	/**
	 * Sets the placeholder delimiters used by `t()`'s context interpolation (default `{` / `}`).
	 */
	public static function setInterpolation(string $start, string $end):void{
		self::$interpolationStart = $start;
		self::$interpolationEnd = $end;
	}
	/**
	 * Loads `resource/i18n/{$namespace}/{language}.php` for each given namespace and merges it into
	 * `$translations[$namespace]`. Silently no-ops a namespace whose file doesn't exist.
	 */
	public static function load(string ...$namespaces):void{
		foreach($namespaces as $namespace){
			if(is_null(self::$language))self::setLanguage();
			if(is_null(self::$directory))
			$filePath = Path::resource().'/i18n/'.$namespace.'/'.self::$language.'.php';
			if(file_exists($filePath)){
				$translations[$namespace] = include $filePath;
				self::$translations = array_merge(self::$translations, $translations);
			}
		}
	}
	/**
	 * @param array<string, string> $context
	 */
	public static function t(string $key, array $context = []):string{
		$parts = explode('.', $key);
		$value = self::$translations;
		foreach($parts as $part){
			if(is_array($value) && isset($value[$part])){
				$value = $value[$part];
			}else{
				return $key;
			}
		}
		if(!is_string($value)){
			return $key;
		}
		if($context === []){
			return $value;
		}
		foreach($context as $contextKey => $contextValue){
			$placeholder = self::$interpolationStart.$contextKey.self::$interpolationEnd;
			$value = str_replace($placeholder, (string)$contextValue, $value);
		}
		return $value;
	}
}
