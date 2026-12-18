<?php declare(strict_types=1);
namespace App\Controller;
use App\Base\Controller;
use App\Engine\Core\Env;
use App\Engine\Http\Request;
use App\Engine\Http\Response;
use App\Engine\Http\RouteAttribute;
use App\Facade\MiddlewareFacade;
use App\Facade\ProcessGuardFacade;
use App\View\ApiTransceiver;
use App\View\HtmlPresenter;
use App\View\Context\PageContext;
use App\View\Extension\I18n;
class HomeController extends Controller{
	#[RouteAttribute(method:'GET', path:'/', accept:'text/html')] // just a metadata, not referenced anywhere.
	public static function index(Request $request):Response{
		return ProcessGuardFacade::guard(
			function()use($request):Response{
				MiddlewareFacade::web();
				I18n::setLanguage('en');
				I18n::load('public');
				$res = new Response();
				$page = new PageContext();
				$page->title('Frrame');
				$page->index('home');
				$html = new HtmlPresenter();
				$html->set('page',$page)
					->set('message', 'Thank you for using '.Env::get('APP_NAME').'!');
				$html->render('/home.php');
				$res->body($html->getClean());
				return $res;
			},function(\Throwable $t)use($request):Response{
				$res = new Response();
				$html = new HtmlPresenter();
				$html->render('/error/500.html');
				return $res->status(500)->body($html->getClean());
			}
		);
	}
	#[RouteAttribute(method:'GET', path:'/status', accept:'application/json')]
	public static function status(Request $request):Response{
		return ProcessGuardFacade::guard(
			function()use($request):Response{
				MiddlewareFacade::web();
				I18n::setLanguage();
				I18n::load('public');
				$name = (string)Env::get('APP_NAME');
				$version = (string)Env::get('APP_VERSION');
				return new ApiTransceiver(new Response(), $request->header)->respond(
					ApiTransceiver::SUCCESS, I18n::t('public.status.ok', ['name' => $name, 'version' => $version]),
					[
						'name' => $name,
						'version' => $version,
						'gzipTest' => str_repeat('Frrame', 4096),
					], true
				);
			},fn(\Throwable $t):Response=>new ApiTransceiver(new Response(), $request->header)->respond(5, 'sum tim wong')
		);
	}
	#[RouteAttribute(method:'GET', path:'/debug', accept:'text/html')]
	public static function debug(Request $request):Response{
		return ProcessGuardFacade::guard(
			function()use($request):Response{
				MiddlewareFacade::web();
				$res = new Response();
				$res->body(function()use($request):void{
					echo '<pre>';
					var_dump($request);
					echo '</pre>';
				});
				return $res;
			}
		);
	}
}
