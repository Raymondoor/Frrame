<?php declare(strict_types=1);
use App\View\Extension\I18n;
?>
<!DOCTYPE html>
<html lang="en">
<?php $this->render('/component/head.php');?>
<body>
<?php $this->render('/component/header.php');?>
<main class="screen">
	<div id="welcomeCard">
		<h1><?=$this->page->title()?></h1>
		<em><h4><?=$this->message?></h4></em>
		<p><?=I18n::t('public.welcome.desc')?></p>
	</div>
</main>
</body>
</html>