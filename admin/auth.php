<?php
require_once dirname(__DIR__) . '/functions.php';
if (!is_admin()) {
    redirect('index.php');
}
