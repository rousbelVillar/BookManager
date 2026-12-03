<?php
require_once __DIR__ . '/config/database.php';

$db = (new Database())->getConnection();
echo 'Connected to: ' . $db->query('SELECT DATABASE()')->fetchColumn();