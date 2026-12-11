<?php declare(strict_types=1);
namespace App\Factory;
use App\Engine\Core\Path;
use App\Engine\Http\Request;
use App\Engine\Http\Router;
use App\Engine\Http\Route;
use App\Engine\Http\Response;
use App\Engine\Http\RequestBuilder;
use App\Engine\Http\ResponseHandler;
use App\Engine\Http\Router\MethodRouter;
class HttpFactory{

	public ?Route $notFound = null;
	/**
	 * Matched `Route` from the registered list
	 */
	public ?Route $route = null;
	public Request $request;
	public mixed $response;
	public function __construct(){
		
	}
	/**
	 * @param Route[] $routes
	 */
	public function routes(array $routes = []):self{
		Router::register($routes); // register available `Route`s
		return $this;
	}
	public function routesPath(?string $routePath):self{
		$this->routes(require($routePath === null ? Path::resource().'/route/main.php' : $routePath));
		return $this;
	}
	public function boot():self{
		$this->request = RequestBuilder::build(); // constructs `Request` object
		return $this;
	}
	public function handle(bool $withPaths = false):bool{
		if(!$withPaths){
			$this->route = MethodRouter::dispatch($this->request, Router::$routes); // find correct `Route` to execute
		}else{
			$this->route = Router::dispatch($this->request); // find correct `Route` to execute
		}
		if(!is_null($this->route)){
			$response = $this->route->run($this->request);
		}else{
			$response = is_null($this->notFound) ? new Response()->status(404) : $this->notFound->run($this->request);
		}
		ResponseHandler::handle($response);
		return true;
	}
	public function notFound(?Route $route = null):self{
		$this->notFound = $route;
		return $this;
	}
}
