<?php declare(strict_types=1);
namespace App\Engine;
final class Core{
    /**
     * Boot Core requirements
     * @throws \RuntimeException when environment file could not be found
     */
    public static function boot():bool{
		if(!Core\Env::load(Core\Path::root().'/env.php')){
			throw new \RuntimeException('Environment variables could not be loaded.');
		}
		if(!Core\Log\Log::setPath(Core\Path::log())){
			error_log('['.date('Y-m-d H:i:s').'] '.'Log path cannot be set. The application will run without logs.', 3, __DIR__.'/../../log/logger.log');
		}
		if(!Core\Ini::setErrorDisplay(!Core\Env::get('APP_PROD',true))){
			Core\Log\Log::alert('bootstrap', 'Error display mode could not specified.');
		}
		if(!Core\Ini::setErrorReporting(Core\Env::get('APP_ERROR_ALL',false))){
			Core\Log\Log::alert('bootstrap', 'Error reporting level could not specified.');
		}
		if(!Core\Ini::setTimezone(Core\Env::get('APP_TIMEZONE','UTC'))){
			Core\Log\Log::warning('bootstrap', 'Timezone could not be specified.');
		}
		if(!Core\ExceptionHandler::load(Core\Env::get('APP_PROD',true))){
			Core\Log\Log::alert('bootstrap', 'Exception handler could not be registered.');
		}
		if(!Core\Url::load((string)Core\Env::get('APP_URL'))){
			Core\Log\Log::warning('bootstrap', 'Url definition could not be specified.');
		}
		return true;
    }
}
