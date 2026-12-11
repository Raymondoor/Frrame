<?php declare(strict_types=1);
namespace App\Controller\Manager;
use App\Base\Controller;
use App\Engine\Core\Url;
use App\Engine\Http\Request;
use App\Engine\Http\Response;
use App\Engine\Http\RouteAttribute;
use App\Facade\MiddlewareFacade;
class ManagerController extends Controller{
	#[RouteAttribute(method:'GET', path:'/manager', accept:'text/html')]
	public static function index(Request $request):Response{
		MiddlewareFacade::web(); // load session
		if(true){ // is not logged in placeholder.
			return new Response()->header('Location', Url::home().'/login')->status(302);
		}
		$res = new Response();
		$res->body('<h1>Manager Page</p1>');
		return $res;
	}
}
