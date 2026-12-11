<?php declare(strict_types=1);
namespace App\Engine\Extension;
/**
 * Database connection and PDO management
 */
class Database{
	public static ?\PDO $pdo = null;
    public static string $driver = '';
    public static string $dsn = '';
    public static ?string $username = null;
    public static ?string $password = null;
    public static ?array $options = [];
	/**
	 * Connect using `\PDO`
	 * @param 'sqlite'|'mysql'|'pgsql' $driver
	 * @param string $dsn The remaining dsn
	 * @param string $username
	 * @param string $password
	 * @param array $options Optional PDO options
	 * @throws \PDOException
	 * @return bool `true` on success
	 */
	public static function connect(string $driver, string $dsn, ?string $username = null, ?string $password = null, ?array $options = null):bool{
		if(!self::connected()){
			self::$driver = $driver;
            self::$dsn = $dsn;
            self::$username = $username;
            self::$password = $password;
			$defaultOptions = [
				\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
				\PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
				\PDO::ATTR_TIMEOUT => 10,
				\PDO::ATTR_EMULATE_PREPARES => false,
			];
            // No `array_merge()` because it modifies attribute keys' index.
            self::$options = $defaultOptions + $options;
            $pdodsn = self::$driver.':'.self::$dsn;
			self::$pdo = new \PDO($pdodsn, self::$username, self::$password, self::$options);
		}
		return true;
	}
	/**
	 * Set `self::$pdo` to `null`.
	 */
	public static function close():void{
		self::$pdo = null;
	}
	/**
	 * @return bool `true` if PDO connection exists
	 */
	public static function connected():bool{
		return self::$pdo !== null;
	}
	/**
	 * @return ?\PDO Returns the connected PDO as is.
	 */
	public static function getConnection():?\PDO{
		return self::$pdo;
	}
	/**
	 * @param string $query SQL
	 */
	public static function exec(string $query):int|bool{
		return self::$pdo->exec($query);
	}
	/**
	 * Run query using a prepared statement
	 * @param string $query SQL
	 * @param array $params Parameters
	 * @return \PDOStatement|bool Returns the result of `PDOStatement::execute()`
	 */
	public static function run(string $query, array $params = []):\PDOStatement|bool{
		$statement = self::$pdo->prepare($query);
		$statement->execute($params);
		return $statement;
	}
	/**
	 * Returns an array from `fetchAll()`.
	 * @param string $query SQL
	 * @param array $params Parameters
	 */
	public static function select(string $query, array $params = []):array{
		$statement = self::run($query,$params);
		return $statement->fetchAll(self::$options[\PDO::ATTR_DEFAULT_FETCH_MODE]);
	}
    /**
     * Returns a `\Generator` using `fetch()`for each row.
	 * Useful when memory limitations are expected.
     * @param string $query SQL
     * @param array $params Parameters
     * @return \Generator Not an `array`
     */
    public static function select_unbuffered(string $query, array $params = []):\Generator{
        $statement = self::run($query,$params);
        while($data = $statement->fetch(self::$options[\PDO::ATTR_DEFAULT_FETCH_MODE])){
            yield $data;
        }
    }
	/**
	 * Runs `PDO::lastInsertId()`
	 */
	public static function lastInsertId(?string $name = null):string{
		return self::$pdo->lastInsertId($name);
	}
	public static function beginTransaction():bool{
		return self::$pdo->beginTransaction();
	}
	public static function inTransaction():bool{
		return self::$pdo->inTransaction();
	}
	public static function commit():bool{
		return self::$pdo->commit();
	}
	public static function rollBack():bool{
		return self::$pdo->rollBack();
	}
	public static function transact(callable $fn):mixed{
		$isOuter = !self::getConnection()->inTransaction();
		if($isOuter)self::beginTransaction();
		try{
			$result = $fn();
			if($isOuter)self::commit();
			return $result;
		}catch(\Throwable $t){
			if($isOuter)self::rollBack();
			throw $t;
		}
	}
}