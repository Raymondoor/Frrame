<?php declare(strict_types=1);
namespace App\Engine\Http;
use App\Engine\Http\Request;
use App\Engine\Http\Router\PathRouter;
use App\Engine\Http\Router\MethodRouter;
/**
 * Handles registered routes and dispatches requests to the first matching route.
 */
final class Router{
	/**
	 * List of registerd routes in a flat array.
	 * @var Route[]
	 */
	public static array $routes = [];
	/**
	 * Register routes.
	 * @param Route[] $routes
	 */
	public static function register(array $routes):void{
		self::$routes = array_merge(self::$routes, $routes);
	}
	/**
	 * Dispatch request to registered routes and return the first matching route.
	 * Returns null if no route matches.
	 * @param Request $request
	 * @return ?Route
	 */
	public static function dispatch(Request $request):?Route{
		$pathResolvedRoutes = PathRouter::dispatch($request, self::$routes);
		$methodResolvedRoute = MethodRouter::dispatch($request, $pathResolvedRoutes);
		return $methodResolvedRoute;
	}
}
