<?php declare(strict_types=1);
namespace App\Base;
/**
 * Queries directory, mapping to every single table in database.
 * 
 * **Implementation Examples**
 * - `last()` returns the last inserted record for that table. Uses Database Extension to communicate, not the PDO itself.
 */
abstract class Store{
	public static string $tablename = '';
}