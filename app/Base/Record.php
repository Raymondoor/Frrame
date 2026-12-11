<?php declare(strict_types=1);
namespace App\Base;
/**
 * Conventional object to treat domain data as `Record`, that is chainable by other neibouring `Record`s.
 * 
 * **Implementation Examples**
 * - `bringFoo($foo)` assuming `$foo` is a unique identifier along side the usual `id`, such as email, accomplishes the same result as `bring()`.
 * - `withBar()` bring a `BarRecord` and assign to a property, or a property array of the `Record`s.
 */
abstract class Record{
	/**
	 * Instanciates a new `Record` using an identifier for an intended data.
	 * @param int|string $identifier Identifier for record, usually `id` or `rowid`
	 * @return static|false
	 */
	abstract public static function bring(int|string $identifier):static|false;
	/**
	 * Chain all relations a data record has. Not limited to direct `FK`.
	 * @return static
	 */
	abstract public function withAll():static;
	/**
	 * Return all values in properties to a single array.
	 * @return void
	 */
	abstract public function toArray():array;
}