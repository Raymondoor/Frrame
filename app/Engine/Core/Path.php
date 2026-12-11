<?php declare(strict_types=1);
namespace App\Engine\Core;
final readonly class Path{
	public static function root():string{
		return realpath(__DIR__.'/../../../');
	}
	public static function app():string{
		$p = realpath(self::root().'/app');
		if($p === false)throw new \ErrorException('App path does not exist');
		return $p;
	}
	public static function public():string{
		$p = realpath(self::root().'/public');
		if($p === false)throw new \ErrorException('Public path does not exist');
		return $p;
	}
	public static function resource():string{
		$p = realpath(self::root().'/resource');
		if($p === false)throw new \ErrorException('Resource path does not exist');
		return $p;
	}
	public static function log():string{
		$p = realpath(self::root().'/log');
		if($p === false)throw new \ErrorException('Resource path does not exist');
		return $p;
	}
}