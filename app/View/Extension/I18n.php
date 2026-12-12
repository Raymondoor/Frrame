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
	 * @var array<string, array>
	 */
	public static array $translations = [];
	public static ?string $language = null;
	public static ?string $directory = null;
	public static string $interpolationStart = '{';
	public static string $interpolationEnd = '}';
	public static function setDir(?string $dir = null):void{
		self::$directory = $dir ?? Path::resource().'/i18n';
	}
	/**
	 * Sets the active language; falls back to the session's stored choice,
	 * then the APP_LOCALE environment variable.
	 */
	public static function setLanguage(?string $language = null, string $sessionKey = 'locale'):void{
		if($language !== null){
			self::$language = self::isValidLanguage($language) ? $language : null;
			return;
		}
		$candidate = Session::get($sessionKey);
		if(!is_string($candidate) || !self::isValidLanguage($candidate)){
			$candidate = Env::get('APP_LOCALE');
		}
		self::$language = is_string($candidate) && self::isValidLanguage($candidate)
			? $candidate
			: null;
	}
	private static function isValidLanguage(string $language):bool{
		return preg_match('/\A[A-Za-z]{2,3}(?:[-_][A-Za-z0-9]{2,8})*\z/D', $language) === 1;
	}
	private static function isValidNamespace(string $namespace):bool{
		return preg_match('~\A[A-Za-z0-9_-]+(?:/[A-Za-z0-9_-]+)*\z~D', $namespace) === 1;
	}
	public static function setInterpolation(string $start, string $end):void{
		self::$interpolationStart = $start;
		self::$interpolationEnd = $end;
	}
	/**
	 * Loads `resource/i18n/{namespace}/{language}.php`.
	 * Silently skips missing or invalid translation files.
	 */
	public static function load(string ...$namespaces):void{
		if(self::$directory === null){
			self::setDir();
		}
		if(self::$language === null){
			self::setLanguage();
		}
		if(!is_string(self::$language) || !self::isValidLanguage(self::$language)){
			return;
		}
		$base = realpath(self::$directory);
		if($base === false || !is_dir($base)){
			return;
		}
		foreach($namespaces as $namespace){
			if(!self::isValidNamespace($namespace)){
				continue;
			}
			$filePath = realpath(
				$base.DIRECTORY_SEPARATOR.
				str_replace('/', DIRECTORY_SEPARATOR, $namespace).
				DIRECTORY_SEPARATOR.self::$language.'.php'
			);
			if($filePath === false || !is_file($filePath)){
				continue;
			}
			// Ensure the resolved file remains inside the i18n directory.
			$prefix = rtrim($base, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
			if(!str_starts_with($filePath, $prefix))continue;
			$loaded = include $filePath;
			if(!is_array($loaded))continue;
			self::$translations[$namespace] = array_replace_recursive(
				self::$translations[$namespace] ?? [],
				$loaded
			);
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
			$value = str_replace($placeholder, $contextValue, $value);
		}
		return $value;
	}
}
