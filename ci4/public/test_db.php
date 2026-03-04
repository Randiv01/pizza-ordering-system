<?php
require '../app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/bootstrap.php';
$db = \Config\Database::connect();
$query = $db->query('SELECT id, image, title FROM pizzas');
echo "<pre>";
print_r($query->getResultArray());
echo "</pre>";
