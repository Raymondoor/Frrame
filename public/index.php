<?php declare(strict_types=1);
use App\Engine\Core;
use App\Engine\Core\Path;
use App\Factory\HttpFactory;
try{
	require_once __DIR__.'/../vendor/autoload.php';
	Core::boot();
	$http = new HttpFactory();
	$http->routesPath(Path::resource().'/route/main.php')
		->boot()
		->handle(true); // `true` if uri routing is also handled.
	return;
}catch(\Throwable){
	http_response_code(503);
	return;
}
