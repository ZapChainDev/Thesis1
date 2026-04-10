<?php
require_once __DIR__ . '/../config/db.php';
// Clear demo session
session_unset();
session_destroy();
header('Location: ' . BASE_URL . '/index.php');
exit;
