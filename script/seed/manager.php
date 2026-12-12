<?php declare(strict_types=1);
namespace App\Seed;
require_once __DIR__.'/../../vendor/autoload.php';
use App\Dictionary\ManagerRole;
use App\Engine\Core\Env;
use App\Engine\Extension\Database;
use App\Store\ManagerStore;

$managers = [
	['email' => 'admin@example.com', 'name' => 'Admin', 'password' => 'password', 'role' => ManagerRole::ADMIN],
];
Env::load(__DIR__.'/../../env.php');
Database::connect(Env::get('DB_DRIVER'),Env::get('DB_DSN'),Env::get('DB_USER'),Env::get('DB_PASS'));
foreach($managers as $manager){
	if(ManagerStore::findByEmail($manager['email']) !== false)continue;
	ManagerStore::insert(
		$manager['email'],
		$manager['name'],
		password_hash($manager['password'], PASSWORD_DEFAULT),
		$manager['role']->value
	);
}
return;
