<?php declare(strict_types=1);
namespace App\Engine\Http\Request;
enum RequestMethod:string{
	case GET = 'GET';
	case QUERY = 'QUERY';
	case HEAD = 'HEAD';
	case POST = 'POST';
	case PUT = 'PUT';
	case DELETE = 'DELETE';
	case CONNECT = 'CONNECT';
	case OPTIONS = 'OPTIONS';
	case TRACE = 'TRACE';
	case PATCH = 'PATCH';
}