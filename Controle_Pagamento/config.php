<?php
define('DB_HOST', 'controle_pagam.mysql.dbaas.com.br');
define('DB_NAME', 'controle_pagam');
define('DB_USER', 'controle_pagam');
define('DB_PASS', 'V1405n2604!');
define('SITE_NAME', 'Sistema de Folha');
date_default_timezone_set('America/Sao_Paulo');

if (session_status() === PHP_SESSION_NONE) session_start();

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch(PDOException $e) { die("Erro: " . $e->getMessage()); }

function redirect($url) { header("Location: $url"); exit; }
function isLoggedIn() { return isset($_SESSION['usuario_id']); }
function requireLogin() { if (!isLoggedIn()) redirect('login.php'); }
function getUserRole() { return $_SESSION['usuario_tipo'] ?? null; }
?>