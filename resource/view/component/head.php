<?php declare(strict_types=1);
use App\View\Extension\ViteHandler;
?>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?=ViteHandler::index($this->page->index())?>
	<script>window.HOME_URL="<?=$this->page->get('HOME_URL')?>";</script>
	<?=ViteHandler::getEntry()?>
	<title><?=$this->page->title() ?? $_ENV['APP_NAME']?></title>
</head>
