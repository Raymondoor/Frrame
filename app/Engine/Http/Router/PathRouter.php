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
final class PathRouter {
    /**
     * Returns Routes matching the current application path.
     * @param Request $request Incoming request
     * @param Route[] $routes
     * @return Route[] Matched Routes, ordered by specificity
     */
    public static function dispatch(Request $request, array $routes): array {
        $path = self::resolvePath($request);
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
            foreach($route->parameters as $name){
                $params[$name] = rawurldecode($matches[$name]);
            }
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
    private static function resolvePath(Request $request):string{
        $uri = (string)$request->header->uri;
        $path = parse_url($uri, PHP_URL_PATH);
        if(!is_string($path) || $path === ''){
            $path = '/';
        }
        $base = parse_url((string)Env::get('APP_URL', ''), PHP_URL_PATH);
        $base = is_string($base) ? trim($base, '/') : '';
        if($base !== ''){
            $base = '/'.$base;
            if($path === $base){
                $path = '/';
            }elseif(str_starts_with($path, $base.'/')){
                $path = substr($path, strlen($base));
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
    private static function getSpecificity(Route $route): array {
        $specificity = [];
        foreach(explode('/', trim($route->path, '/')) as $segment){
            $specificity[] = preg_match(
                '/^\{[a-zA-Z_][a-zA-Z0-9_]*\}$/D',
                $segment
            ) ? 0 : 1;
        }
        return $specificity;
    }
}
