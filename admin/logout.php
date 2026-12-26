<?php
require_once dirname(__DIR__) . '/functions.php';
unset($_SESSION['admin']);
session_regenerate_id(true);
redirect('index.php');
