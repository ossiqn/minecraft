<?php
require_once __DIR__.'/includes/config.php';
doLogout();
redirect(SITE_URL.'/');
