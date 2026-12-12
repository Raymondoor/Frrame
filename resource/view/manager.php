<?php declare(strict_types=1);
use App\View\Extension\I18n;
?>
<!DOCTYPE html>
<html lang="en">
<?php $this->render('/component/head.php');?>
<body>
<?php $this->render('/component/header.php');?>
<main class="screen">
	<div id="managerCard">
		<h1><?=$this->page->title()?></h1>
		<p><?=htmlspecialchars(I18n::t('manager.dashboard.signedInAs',[
			'name' => $this->manager['name'],
			'role' => $this->manager['role']
		]))?></p>
		<button type="button" id="logoutButton"><?=I18n::t('manager.dashboard.logout')?></button>
		<p class="formMessage" id="logoutMessage" role="status" aria-live="polite"></p>
	</div>
</main>
</body>
</html>
