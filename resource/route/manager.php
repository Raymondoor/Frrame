<?php declare(strict_types=1);
use App\Controller\Manager\ManagerController;
use App\Engine\Http\Response;
use App\Engine\Http\Route;
use App\Engine\Http\Request;

use App\Controller\Manager\LoginController;
/**
 * @prefix /
 */
return [
	Route::route('GET','/login', fn(Request $request):Response=>LoginController::index($request)),
	Route::route('POST','/login', fn(Request $request):Response=>LoginController::authenticate($request)),
	Route::route('POST','/logout', fn(Request $request):Response=>LoginController::revoke($request)),
	Route::route('GET','/manager', fn(Request $request):Response=>ManagerController::index($request)),
];
