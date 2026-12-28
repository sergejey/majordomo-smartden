<?php

$dictionary = array(
	'SMARTDEN_PAGES' => 'Pages:',
	'SMARTDEN_LOG_UPDATING' => 'Updating %s',
	'SMARTDEN_LOG_RUNNING' => 'running %s',
	'SMARTDEN_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
