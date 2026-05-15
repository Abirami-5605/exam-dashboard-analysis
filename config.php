<?php
// Database configuration for XAMPP
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'exam_dashboard');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    die('Database connection failed: ' . htmlspecialchars($mysqli->connect_error) .
        '<br>Please import database/exam_dashboard.sql via phpMyAdmin and verify credentials in config.php.');
}
$mysqli->set_charset('utf8mb4');

define('BASE_URL', '/exam-dashboard');

function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect($url){ header('Location: '.$url); exit; }
function require_student(){ if(empty($_SESSION['student_id'])) redirect(BASE_URL.'/index.php'); }
function require_staff(){ if(empty($_SESSION['staff_id_pk'])) redirect(BASE_URL.'/index.php?role=staff'); }
function flash($k,$v=null){ if($v===null){ $x=$_SESSION['flash'][$k]??null; unset($_SESSION['flash'][$k]); return $x;} $_SESSION['flash'][$k]=$v; }
