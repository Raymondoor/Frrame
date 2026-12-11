<?php declare(strict_types=1);
namespace App\Engine\Http;
use App\Engine\Http\Request\RequestHeader;
use App\Engine\Http\Request\RequestBody;
use App\Engine\Http\Request;
final class RequestBuilder{
	public static function build():Request{
		$h = self::buildHeader();
		return new Request($h,self::buildBody($h));
	}
	public static function buildHeader():RequestHeader{
		$h = new RequestHeader();
		$h->load();
		return $h;
	}
	public static function buildBody(RequestHeader $h):RequestBody{
		$b = new RequestBody();
		$b->load($h);
		return $b;
	}
}