<?php declare(strict_types=1);
use App\Engine\Http\Response;
use App\Engine\Http\Route;
use App\Engine\Http\Request;

use App\Controller\HomeController;
return Route::group('/',[
	Route::route('GET','/', fn(Request $request):Response=>HomeController::index($request)),
	Route::route('GET','/status', fn(Request $request):Response=>HomeController::status($request)),
	Route::route('GET','/debug', fn(Request $request):Response=>HomeController::debug($request)),
	Route::group('/',require_once __DIR__.'/manager.php'),
]);
