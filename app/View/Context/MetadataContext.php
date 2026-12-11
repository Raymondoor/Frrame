<?php declare(strict_types=1);
namespace App\View\Context;
final class MetadataContext{
	/** 
	 * @var array<string<string>>
	 * @see https://gist.github.com/whitingx/3840905
	 */
	public array $meta = [
		'keywords' => '',
		'description' => '',
		'subject' => '',
		'copyright' => '',
		'language' => '',
		'robots' => '',
		'revised' => '',
		'abstract' => '',
		'topic' => '',
		'summary' => '',
	];
	/** @param array<string,mixed> $meta */
	public function __construct(array $meta = []){
		if($meta !== []) $this->set($meta);
	}
	/**
	 * @param array<string,mixed> $meta
	 * @return array<string,mixed>
	 */
	public function set(array $meta):self{
		$this->meta = array_merge($this->meta, $meta);
		return $this;
	}
	public function get(string $key):string|null{
		return $this->meta[$key] ?? null;
	}
	public function showSet():string|null{
		$html = '';
		foreach($this->meta as $name => $content){
			$html .= $content === '' ? '' : '<meta name="'.htmlspecialchars($name).'" content="'.htmlspecialchars($content).'" />'.PHP_EOL;
		}
		return $html;
	}
	public function keywords(?string $keywords = null):string{
		if(!is_null($keywords)){
			$this->set(['keywords' => $keywords]);
		}
		return $this->get('keywords');
	}
	public function description(?string $description = null):string{
		if(!is_null($description)){
			$this->set(['description' => $description]);
		}
		return $this->get('description');
	}
}