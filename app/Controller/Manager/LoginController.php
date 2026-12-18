<?php declare(strict_types=1);
namespace App\Controller\Manager;
use App\Base\Controller;
use App\Engine\Core\Url;
use App\Engine\Http\Request;
use App\Engine\Http\Request\RequestMethod;
use App\Engine\Http\Response;
use App\Engine\Http\RouteAttribute;
use App\Facade\MiddlewareFacade;
use App\Facade\ProcessGuardFacade;
use App\Logic\Authentication;
use App\View\ApiTransceiver;
use App\View\Context\PageContext;
use App\View\Extension\I18n;
use App\View\HtmlPresenter;
class LoginController extends Controller{
	#[RouteAttribute(method:RequestMethod::GET, path:'/login', accept:'text/html')]
	public static function index(Request $request):Response{
		return ProcessGuardFacade::guard(
			function():Response{
				MiddlewareFacade::web();
				if(Authentication::check()){
					return new Response()->header('Location', Url::home().'/manager')->status(302);
				}
				I18n::setLanguage();
				I18n::load('public','manager');
				$page = new PageContext();
				$page->title(I18n::t('manager.login.title'));
				$page->index('login');
				$html = new HtmlPresenter();
				$html->set('page',$page);
				$html->render('/login.php');
				return new Response()->body($html->getClean());
			},function(\Throwable $t):Response{
				$html = new HtmlPresenter();
				$html->render('/error/500.html');
				return new Response()->status(500)->body($html->getClean());
			}
		);
	}
	#[RouteAttribute(method:RequestMethod::POST, path:'/login', accept:'application/json')]
	public static function authenticate(Request $request):Response{
		return ProcessGuardFacade::guard(
			function()use($request):Response{
				MiddlewareFacade::web();
				MiddlewareFacade::db();
				I18n::setLanguage();
				I18n::load('manager');
				$api = new ApiTransceiver(new Response(), $request->header);
				$input = $request->body->json ?? $request->body->form ?? [];
				$email = is_string($input['email'] ?? null) ? trim($input['email']) : '';
				$password = is_string($input['password'] ?? null) ? $input['password'] : '';
				if($email === '' || $password === ''){
					return $api->respond(ApiTransceiver::REQ_EMPTY_DATA, I18n::t('manager.login.empty'));
				}
				$manager = Authentication::attempt($email, $password);
				if($manager === false){
					return $api->respond(ApiTransceiver::REQ_INVALID_DATA, I18n::t('manager.login.invalid'));
				}
				Authentication::login($manager);
				return $api->respond(
					ApiTransceiver::SUCCESS,
					I18n::t('manager.login.success',['name' => $manager->name]),
					['redirect' => '/manager']
				);
			},fn(\Throwable $t):Response=>new ApiTransceiver(new Response(), $request->header)->respond(
				ApiTransceiver::SERVER_ERROR, 'An unexpected error occurred.'
			)
		);
	}
	#[RouteAttribute(method:RequestMethod::POST, path:'/logout', accept:'application/json')]
	public static function revoke(Request $request):Response{
		return ProcessGuardFacade::guard(
			function()use($request):Response{
				MiddlewareFacade::web();
				I18n::setLanguage();
				I18n::load('manager');
				Authentication::logout();
				return new ApiTransceiver(new Response(), $request->header)->respond(
					ApiTransceiver::SUCCESS,
					I18n::t('manager.dashboard.loggedOut'),
					['redirect' => '/login']
				);
			},fn(\Throwable $t):Response=>new ApiTransceiver(new Response(), $request->header)->respond(
				ApiTransceiver::SERVER_ERROR, 'An unexpected error occurred.'
			)
		);
	}
}
