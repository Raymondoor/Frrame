<?php declare(strict_types=1);
namespace App\Migration;
final class M0001CreateManagerTable{
	public static function up():string{
		return <<<SQL
		CREATE TABLE IF NOT EXISTS manager(
			id INTEGER PRIMARY KEY AUTOINCREMENT,
			email TEXT NOT NULL UNIQUE,
			name TEXT NOT NULL,
			password_hash TEXT NOT NULL,
			role INTEGER NOT NULL,
			created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
		);
		SQL;
	}
}
