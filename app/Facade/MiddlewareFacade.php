<?php declare(strict_types=1);
namespace App\Facade;
use App\Engine\Core\Env;
use App\Engine\Extension\Cookie;
use App\Engine\Extension\Session;
use App\Engine\Extension\Database;
final class MiddlewareFacade{
	public static function web():bool{
		$is_secure = str_starts_with(Env::get('APP_URL'), 'https');
		Cookie::$secure = $is_secure;
		Session::load($is_secure);
		return true;
	}
	public static function db():bool{
		return Database::connect(Env::get('DB_DRIVER'),Env::get('DB_DSN'),Env::get('DB_USER'),Env::get('DB_PASS'));
	}
}
