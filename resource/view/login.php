<?php declare(strict_types=1);
use App\View\Extension\I18n;
?>
<!DOCTYPE html>
<html lang="en">
<?php $this->render('/component/head.php');?>
<body>
<?php $this->render('/component/header.php');?>
<main class="screen">
	<form id="loginForm" class="formCard" method="post" action="login">
		<h1><?=$this->page->title()?></h1>
		<label for="loginEmail"><?=I18n::t('manager.login.email')?></label>
		<input type="email" id="loginEmail" name="email" autocomplete="username" required placeholder="admin@example.com">
		<label for="loginPassword"><?=I18n::t('manager.login.password')?></label>
		<input type="password" id="loginPassword" name="password" autocomplete="current-password" required placeholder="password">
		<button type="submit" id="loginSubmit"><?=I18n::t('manager.login.submit')?></button>
		<p class="formMessage" id="loginMessage" role="status" aria-live="polite"></p>
	</form>
</main>
</body>
</html>
