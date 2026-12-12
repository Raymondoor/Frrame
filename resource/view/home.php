<?php declare(strict_types=1);
use App\Engine\Core\Env;
use App\Engine\Core\Url;
use App\View\Extension\I18n;
?>
<!DOCTYPE html>
<html lang="en">
<?php $this->render('/component/head.php');?>
<body>
<?php $this->render('/component/header.php');?>
<main class="screen">
	<div id="welcomeCard">
		<h1><?=I18n::t('public.welcome.title',['name' => Env::get('APP_NAME')])?></h1>
		<em><h4><?=$this->message?></h4></em>
		<p><?=I18n::t('public.welcome.desc')?></p>
		<a id="welcomeLogin" href="<?=Url::home()?>/login"><?=I18n::t('public.welcome.login')?></a>
		<p class="formMessage" id="welcomeStatus" role="status" aria-live="polite"></p>
	</div>
</main>
</body>
</html>
