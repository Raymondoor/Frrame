<?php declare(strict_types=1);
namespace App\Engine\Http;
use App\Engine\Http\Request;
use App\Engine\Http\Request\RequestMethod;
final class Route{
	public readonly \Closure $proc;
	public readonly RequestMethod $method;
	public readonly ?string $path;
	public readonly ?string $regex;
	public readonly array $parameters;
	public array $params = [];
	public function __construct(\Closure $proc, RequestMethod|string $method = 'GET', ?string $path = null){
		$this->proc = $proc;
		if(is_string($method)){
			$method = RequestMethod::tryFrom(strtoupper($method));
			if($method === null)throw new \InvalidArgumentException('Invalid HTTP method.');
		}
		$this->method = $method;
		$this->path = $path === null ? null : self::normalizePath($path);
		if($this->path === null){
			$this->regex = null;
			$this->parameters = [];
			return;
		}
		[$this->regex, $this->parameters] = self::compilePath($this->path);
	}
	public function setParams(array $params):void{
		$this->params = $params;
	}
	public function run(Request $request):mixed{
		return ($this->proc)($request, $this->params);
	}
	/** Create a route definition. */
	public static function route(string|RequestMethod $method, ?string $path, \Closure $proc):Route{
		if(is_string($method)){
			$method = RequestMethod::tryFrom(strtoupper($method));
			if($method === null)throw new \InvalidArgumentException('Invalid HTTP method.');
		}
		return new Route($proc, $method, $path);
	}
	/**
	 * Create a route group.
	 * @param Route[]|array[] $group
	 * @return Route[]
	 */
	public static function group(string $path, array $group):array{
		$prefix = self::normalizePath($path);
		$routes = [];
		foreach($group as $item){
			if(is_array($item)){
				$routes = array_merge($routes, self::group($prefix, $item));
				continue;
			}
			if(!$item instanceof Route){
				throw new \InvalidArgumentException('Route group must contain Route instances or nested groups.');
			}
			$routePath = $item->path === null
				? null
				: ($prefix === '/'
					? $item->path
					: ($item->path === '/' ? $prefix : $prefix . $item->path)
				);
			$routes[] = new Route($item->proc, $item->method, $routePath);
		}
		return $routes;
	}
	/** Compile a route path into a regex and parameter names. */
	private static function compilePath(string $path):array{
		if($path === '/')return ['#\A/\z#', []];
		$segments = explode('/', trim($path, '/'));
		if(in_array('', $segments, true)){
			throw new \InvalidArgumentException('Route path must not contain empty segments.');
		}
		$names = [];
		$regex = '';
		foreach($segments as $segment){
			if($segment === '.' || $segment === '..'){
				throw new \InvalidArgumentException('Route path must not contain dot segments.');
			}
			$regex .= '/';
			if(preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/D', $segment, $match)){
				$name = $match[1];
				if(isset($names[$name])){
					throw new \InvalidArgumentException("Duplicate route parameter: {$name}");
				}
				$names[$name] = true;
				$regex .= '(?P<' . $name . '>[^/]+)';
			}else{
				if(str_contains($segment, '{') || str_contains($segment, '}')){
					throw new \InvalidArgumentException("Invalid route parameter declaration: {$segment}");
				}
				$regex .= preg_quote($segment, '#');
			}
		}
		return ['#\A' . $regex . '\z#', array_keys($names)];
	}
	private static function normalizePath(string $path):string{
		$path = '/'.trim($path, '/');
		return $path === '' ? '/' : $path;
	}
}
