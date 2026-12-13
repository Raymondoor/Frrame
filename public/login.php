<?php declare(strict_types=1);
use App\Controller\Manager\LoginController;
use App\Engine\Core;
use App\Engine\Http\Request;
use App\Engine\Http\Route;
use App\Factory\HttpFactory;

require_once __DIR__.'/../vendor/autoload.php';
Core::boot();

$routes = [
	new Route(fn(Request $request)=>LoginController::index($request),'GET'), // new route object
	Route::route('POST',null,fn(Request $request)=>LoginController::authenticate($request)), // or with static helper
];
// Works without mod_rewrite
$http = new HttpFactory();
$http->routes($routes)
	->boot()
	->handle();
return;
