<?php declare(strict_types=1);
namespace App\Migration;
require_once __DIR__.'/../../vendor/autoload.php';
use App\Engine\Core\Env;
use App\Engine\Extension\Database;

$migrations = [
	M0001CreateManagerTable::class,
];
Env::load(__DIR__.'/../../env.php');
Database::connect(Env::get('DB_DRIVER'),Env::get('DB_DSN'),Env::get('DB_USER'),Env::get('DB_PASS'));
foreach($migrations as $migration){
	Database::exec($migration::up());
}
return;