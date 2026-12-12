<?php declare(strict_types=1);
namespace App\Record;
use App\Base\Record;
use App\Dictionary\ManagerRole;
use App\Store\ManagerStore;
final class ManagerRecord extends Record{
	public function __construct(
		public int $id,
		public string $email,
		public string $name,
		public ManagerRole $role,
		#[\SensitiveParameter] public string $passwordHash = ''
	){}
	public static function bring(int|string $identifier):static|false{
		$row = ManagerStore::find((int)$identifier);
		return $row === false ? false : self::fromRow($row);
	}
	public static function bringEmail(string $email):static|false{
		$row = ManagerStore::findByEmail($email);
		return $row === false ? false : self::fromRow($row);
	}
	public function withAll():static{
		return $this;
	}
	public function toArray():array{
		return [
			'id' => $this->id,
			'email' => $this->email,
			'name' => $this->name,
			'role' => $this->role->name
		];
	}
	private static function fromRow(array $row):static|false{
		$role = ManagerRole::tryFrom((int)$row['role']);
		if($role === null)return false;
		return new static(
			(int)$row['id'],
			(string)$row['email'],
			(string)$row['name'],
			$role,
			(string)$row['password_hash']
		);
	}
}
