<?php declare(strict_types=1);
namespace App\Controller\Manager;
use App\Base\Controller;
use App\Engine\Http\Request;
use App\Engine\Http\Response;
use App\Engine\Http\RouteAttribute;
use App\View\ApiTransceiver;
class LoginController extends Controller{
	#[RouteAttribute(method:RequestMethod::GET, path:'/login', accept:'text/html')]
	public static function index(Request $request):Response{
		$res = new Response();
		$res->body('LOGIN CONTROLLER');
		return $res;
	}
	#[RouteAttribute(method:RequestMethod::POST, path:'/login', accept:'application/json')]
	public static function authenticate(Request $request):Response{
		$api = new ApiTransceiver(new Response());
		return $api->respond(2,'Credentials don\'t match.');
	}
}
