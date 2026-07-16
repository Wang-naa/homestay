<?php
require_once 'config/database.php';
require_once 'controllers/RoomController.php';

$database = new Database();
$db = $database->getConnection();

$controller = new RoomController($db);
$controller->index();
?>