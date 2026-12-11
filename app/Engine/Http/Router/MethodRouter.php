<?php declare(strict_types=1);
namespace App\Engine\Http\Router;
use App\Engine\Http\Request;
use App\Engine\Http\Route;
/**
 * Selects the `Route` matching the current request's HTTP method.
 */
final class MethodRouter{
	/**
	 * @param Request $request Incoming request
	 * @param array $routes List of `Route`s that match the request path
	 * @return Route|null
	 */
	public static function dispatch(Request $request, array $routes):?Route{
		foreach($routes as $route){
			if(!$route instanceof Route)continue;
			if($route->method === $request->header->method){
				return $route;
			}
		}
		return null;
	}
}
