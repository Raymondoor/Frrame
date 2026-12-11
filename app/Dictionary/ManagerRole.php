<?php declare(strict_types=1);
namespace App\Dictionary;
enum ManagerRole:int{
    case ADMIN = 1;
    case OWNER = 2;
    case STAFF = 3;
}
