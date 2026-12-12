<?php declare(strict_types=1);
namespace App\Engine\Http\Router;
use App\Engine\Core\Env;
use App\Engine\Http\Request;
use App\Engine\Http\Route;
/**
 * Routes the current request to callbacks matching its registered route.
 *
 * Use only if URL rewriting is enabled.
 */
final class PathRouter{
	/**
	 * Returns Routes matching the current application path.
	 * @param Request $request Incoming request
	 * @param Route[] $routes
	 * @return Route[] Matched Routes, ordered by specificity
	 */
	public static function dispatch(Request $request, array $routes):array{
		$path = self::resolvePath($request);
		if($path === null) return [];
		$matchedRoutes = [];
		// 1. Filter the routes and assign params
		foreach($routes as $index => $route){
			if(!$route instanceof Route)continue;
			// Reset parameters from any previous dispatch.
			$route->setParams([]);
			// Pathless routes are handled by the no-rewrite flow.
			if($route->regex === null)continue;
			if(!preg_match($route->regex, $path, $matches))continue;
			// Extract parameter values.
			$params = [];
			$invalidParams = false;
			foreach($route->parameters as $name){
				$value = self::decodeParameter($matches[$name]);
				if($value === null){
					$invalidParams = true;
					break;
				}
				$params[$name] = $value;
			}
			if($invalidParams)continue;
			$route->setParams($params);
			$matchedRoutes[] = [
				'route' => $route,
				'specificity' => self::getSpecificity($route),
				'index' => $index
			];
		}
		// 2. Reorder
		// Prefer static segments over wildcard segments.
		usort($matchedRoutes, static function($a, $b):int{
			$left = $a['specificity'];
			$right = $b['specificity'];
			foreach($left as $i => $value){
				if($value !== $right[$i]){
					return $right[$i] <=> $value;
				}
			}
			// Preserve registration order when equally specific.
			return $a['index'] <=> $b['index'];
		});
		return array_map(
			static fn(array $item): Route => $item['route'],
			$matchedRoutes
		);
	}
	/**
	 * Resolve the incoming URI into an application-relative path.
	 */
	private static function resolvePath(Request $request):?string{
		$uri = (string)$request->header->uri;
		// Extract the path from the request URI.
		$query = strpos($uri, '?');
		$path = $query === false ? $uri : substr($uri, 0, $query);
		if($path === '' || $path[0] !== '/')return null;

		// Get the application base path.
		$base = parse_url((string)Env::get('APP_URL', ''), PHP_URL_PATH);
		$base = is_string($base) ? trim($base, '/') : '';
		if($path === '' || $path[0] !== '/' || str_starts_with($path, '//')){
			return null;
		}

		// Strip the base path, but only when it matches a complete segment.
		if($base !== ''){
			$base = '/'.$base;
			if($path === $base){
				$path = '/';
			}elseif(str_starts_with($path, $base.'/')){
				$path = substr($path, strlen($base));
			}else{
				return null;
			}
		}
		// Normalize trailing slashes.
		$path = '/'.trim($path, '/');
		return $path === '' ? '/' : $path;
	}
	/**
	 * Determine segment-level route specificity.
	 * 1 = static segment
	 * 0 = wildcard segment
	 */
	private static function getSpecificity(Route $route):array{
		$specificity = [];
		foreach(explode('/', trim($route->path, '/')) as $segment){
			$specificity[] = preg_match(
				'/^\{[a-zA-Z_][a-zA-Z0-9_]*\}$/D',
				$segment
			) ? 0 : 1;
		}
		return $specificity;
	}
	/**
	 * Decode a captured route parameter.
	 * Reject values that could alter the matched path structure.
	 */
	private static function decodeParameter(string $value):?string{
		// Reject malformed percent-encoding.
		if(preg_match('/%(?![0-9a-fA-F]{2})/', $value))return null;
		$value = rawurldecode($value);
		// A parameter must remain within its original path segment.
		if(strpbrk($value, "/\\") !== false)return null;
		// Reject null bytes.
		if(strpos($value, "\0") !== false)return null;
		return $value;
	}
}
