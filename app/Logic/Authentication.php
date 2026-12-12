<?php declare(strict_types=1);
namespace App\Logic;
use App\Engine\Extension\Session;
use App\Record\ManagerRecord;
final class Authentication{
	public const string SESSION_KEY = 'MANAGER_ID';
	public static function attempt(string $email, #[\SensitiveParameter] string $password):ManagerRecord|false{
		$manager = ManagerRecord::bringEmail($email);
		if($manager === false){
			password_verify($password, '$2y$10$'.str_repeat('0', 53));
			return false;
		}
		if(!password_verify($password, $manager->passwordHash))return false;
		return $manager;
	}
	public static function login(ManagerRecord $manager):void{
		Session::regenerateId();
		Session::set(self::SESSION_KEY, $manager->id);
	}
	public static function logout():void{
		Session::unset(self::SESSION_KEY);
		Session::regenerateId();
	}
	public static function check():bool{
		return is_int(Session::get(self::SESSION_KEY));
	}
	public static function manager():?ManagerRecord{
		$id = Session::get(self::SESSION_KEY);
		if(!is_int($id))return null;
		$manager = ManagerRecord::bring($id);
		return $manager === false ? null : $manager;
	}
}
