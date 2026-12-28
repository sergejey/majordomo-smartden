<?php

$dictionary = array(
	'SMARTDEN_PAGES' => 'Сторінки:',
	'SMARTDEN_LOG_UPDATING' => 'Оновлення %s',
	'SMARTDEN_LOG_RUNNING' => 'запущено %s',
	'SMARTDEN_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
