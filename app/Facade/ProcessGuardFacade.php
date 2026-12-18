<?php declare(strict_types=1);
namespace App\Facade;
use App\Engine\Core\Log\Log;
use App\Engine\Core\Log\LogLevel;
use App\Engine\Http\Response;
class ProcessGuardFacade{
	public static function guard(\Closure $proc, ?\Closure $guardProc = null):Response{
		try{
			return $proc();
		}catch(\Throwable $t){
			Log::logException('app','guard',LogLevel::CRITICAL,$t);
			if(is_null($guardProc)){
				return new Response()->status(500);
			}
			return $guardProc($t);
		}
	}
}
