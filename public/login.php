<?php declare(strict_types=1);
use App\Controller\Manager\LoginController;
use App\Engine\Core;
use App\Engine\Http\Request;
use App\Engine\Http\Route;
use App\Factory\HttpFactory;
try{
	require_once __DIR__.'/../vendor/autoload.php';
	Core::boot();

	$routes = [
		// new route object
		new Route(fn(Request $request)=>LoginController::index($request),'GET'),
		// or with static helper
		Route::route('POST',null,fn(Request $request)=>LoginController::authenticate($request)),
	];

	$http = new HttpFactory();
	$http->routes($routes)
		->boot()
		->handle();
	return;
}catch(\Throwable){
	http_response_code(503);
	return;
}
