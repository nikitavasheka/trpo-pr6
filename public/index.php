<?php
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(16));
require_once __DIR__ . '/../src/handler.php';
handleRequest(__DIR__ . '/../data');
