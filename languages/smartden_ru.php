<?php

$dictionary = array(
	'SMARTDEN_PAGES' => 'Страницы:',
	'SMARTDEN_LOG_UPDATING' => 'Обновление %s',
	'SMARTDEN_LOG_RUNNING' => 'запущен %s',
	'SMARTDEN_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
