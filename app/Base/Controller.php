<?php declare(strict_types=1);
namespace App\Base;
use App\Engine\Http\Request;
use App\Engine\Http\Response;
/**
 * Entry to process HTTP request and response.
 * 
 * **Implementation Examples**
 * - `UserController::create($request)`
 * **Optional Parameters**
 * If a controller method requires additional parameters, they can be passed as an array in the second argument.
 * - `UserController::create($request, ['param1' => 'value1', 'param2' => 'value2'])`
 */
abstract class Controller{
	/**
	 * Domain concerned methods to be handed to router.
	 * Does not support parameters as second argument.
	 * @param Request $request
	 * @return Response
	 */
	abstract public static function index(Request $request):Response;
}
