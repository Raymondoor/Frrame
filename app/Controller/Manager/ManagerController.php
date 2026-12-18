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
use App\View\Context\PageContext;
use App\View\Extension\I18n;
use App\View\HtmlPresenter;
class ManagerController extends Controller{
	#[RouteAttribute(method:RequestMethod::GET, path:'/manager', accept:'text/html')]
	public static function index(Request $request):Response{
		return ProcessGuardFacade::guard(
			function():Response{
				MiddlewareFacade::web();
				MiddlewareFacade::db();
				$manager = Authentication::manager();
				if($manager === null){
					return new Response()->header('Location', Url::home().'/login')->status(302);
				}
				I18n::setLanguage();
				I18n::load('public','manager');
				$page = new PageContext();
				$page->title(I18n::t('manager.dashboard.title'));
				$page->index('manager');
				$html = new HtmlPresenter();
				$html->set('page',$page)
					->set('manager',$manager->withAll()->toArray());
				$html->render('/manager.php');
				return new Response()->body($html->getClean());
			},function(\Throwable $t):Response{
				$html = new HtmlPresenter();
				$html->render('/error/500.html');
				return new Response()->status(500)->body($html->getClean());
			}
		);
	}
}
