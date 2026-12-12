<?php declare(strict_types=1);
namespace App\Engine\Core;
final class Env{
	public static string $path;
	private static array $data;
	public static function get(string $key, mixed $default = null):mixed{
		return self::$data[$key] ?? $default;
	}
	public static function load(string $path):bool{
		if(realpath($path)){
			self::$path = $path;
			$extension = pathinfo($path, PATHINFO_EXTENSION);
			return match($extension){
				'php' => self::loadArray(),
				'env' => self::loadDot(),
				'ini' => self::loadIni(),
				default => false,
			};
		}
		return false;
	}
	public static function loadArray():bool{
		self::$data = require_once(self::$path);
		return true;
	}
	public static function loadDot():bool{
		// use DotEnv lib??
		return true;
	}
	public static function loadIni():bool{
		$data = parse_ini_file(self::$path);
		if($data === false)return false;
		self::$data = $data;
		return true;
	}
}
