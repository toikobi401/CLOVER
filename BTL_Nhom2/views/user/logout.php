<?php
session_start();
require_once '../../controllers/UserController.php';

$controller = new UserController(require '../../config/config.php');
$controller->logout();
?>