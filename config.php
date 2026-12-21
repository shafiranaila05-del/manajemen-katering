<?php

date_default_timezone_set('Asia/Jakarta');

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'db_katering');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

define('OMNI_API_URL', 'https://omni.ib-center.com/v1/chat/completions');


define('OMNI_API_KEY', 'API KEY OMNIROUTE');

define('OMNI_MODEL', 'bansos.v1.prodi.mi');

define('SESSION_NAME', 'katering_session');