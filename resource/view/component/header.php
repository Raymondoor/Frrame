<?php declare(strict_types=1);
use App\View\Extension\I18n;
use App\Engine\Core\Env;
use App\Engine\Core\Url;
?>
<header>
	<div class="screen" id="headerContent">
		<a id="headerLogo" href="<?=Url::home()?>"><?=strtoupper(Env::get('APP_NAME'))?></a>
		<ul id="headerList">
			<li><a href="docs"><?=I18n::t('public.header.docs')?></a></li>
			<li><a href="https://github.com/Raymondoor/frrame/"><?=I18n::t('public.header.source')?></a></li>
		</ul>
	</div>
</header>
