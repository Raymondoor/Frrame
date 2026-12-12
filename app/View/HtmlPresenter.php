<?php declare(strict_types=1);
namespace App\View;

use App\Engine\Core\Path;
class HtmlPresenter{
	/** @var string directory to where the html files live. */
	public string $path = '';
	public int $obLevel = 0;
	/** @var array<string,mixed> Readable in an included view as $this->{$key} via __get(). */
	public mixed $data = [];
	public function __construct(?string $path = null){
		$this->path = is_null($path) ? Path::resource().'/view' : $path;
		ob_start();
		$this->obLevel = ob_get_level(); // for future use, to check ob level and not flush something else by mistake.
	}
	/** @param string $key @param mixed $value */
	public function set(string $key, mixed $value):self{
		$this->data[$key] = $value;
		return $this;
	}
	/**
	 * Sets $key if unset, otherwise appends to it (expects `HtmlPresenter::$data[$key]` to already be an array).
	 * @param string $key @param mixed $value
	 */
	public function append(string $key, mixed $value):self{
		if(!isset($this->data[$key])){
			$this->data[$key] = $value;
			return $this;
		}
		$this->data[$key][] = $value;
		return $this;
	}
	public function __get(string $key):mixed{
		return $this->data[$key] ?? null;
	}
	public function __isset(string $key):bool{
		return isset($this->data[$key]);
	}
	/**
	 * includes a file. Never use client input directly.
	 * @param string $file Path relative to set path. default is `resource/view/`. 
	 */
	public function render(string $file):void{
		include(realpath($this->path.$file));
	}
	/**
	 * includes a file once. Never use client input directly.
	 * @param string $file Path relative to set path. default is `resource/view/`.
	 */
	public function render_once($file):void{
		include_once(realpath($this->path.$file));
	}
	public function getClean():string|false{
		return ob_get_clean();
	}
}
