<?php declare(strict_types=1);
namespace App\Store;
use App\Base\Store;
use App\Engine\Extension\Database;
final class ManagerStore extends Store{
	public static string $tablename = 'manager';
	public static function find(int $id):array|false{
		$rows = Database::select('SELECT id, email, name, password_hash, role FROM '.self::$tablename.' WHERE id = :id LIMIT 1',['id' => $id]);
		return $rows[0] ?? false;
	}
	public static function findByEmail(string $email):array|false{
		$rows = Database::select('SELECT id, email, name, password_hash, role FROM '.self::$tablename.' WHERE email = :email LIMIT 1',['email' => $email]);
		return $rows[0] ?? false;
	}
	public static function insert(string $email, string $name, #[\SensitiveParameter] string $passwordHash, int $role):string{
		Database::run('INSERT INTO '.self::$tablename.'(email, name, password_hash, role) VALUES(:email, :name, :password_hash, :role)',[
			'email' => $email,
			'name' => $name,
			'password_hash' => $passwordHash,
			'role' => $role
		]);
		return Database::lastInsertId();
	}
}
