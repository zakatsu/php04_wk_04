<?php
require_once __DIR__ . '/functions.php';

header('Location: ' . (is_logged_in() ? 'input.php' : 'login.php'));
exit;
