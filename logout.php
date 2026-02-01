<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

redirectIfNotLoggedIn();
logout();
redirectTo('login.php');
