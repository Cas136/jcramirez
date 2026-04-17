<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'jcramirez');
define('SITE_URL', 'http://localhost/jcramirez');
define('UPLOAD_DIR', __DIR__ . '/../images/productos/');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS,
                [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
        } catch (PDOException $e) { die("Error de conexión: ".$e->getMessage()); }
    }
    return $pdo;
}
function generarCodigo($p='REP'){ return $p.'-'.strtoupper(substr(uniqid(),- 6)).rand(10,99); }
function generarTicket(){ return 'TKT-'.date('Ymd').'-'.strtoupper(substr(uniqid(),-4)); }
function generarReserva(){ return 'RES-'.date('Ymd').'-'.strtoupper(substr(uniqid(),-4)); }

session_start();
function isLoggedIn(){ return isset($_SESSION['usuario_id']); }
function isAdmin(){ return isset($_SESSION['rol']) && $_SESSION['rol']==='admin'; }
function requireLogin(){ if(!isLoggedIn()){ header('Location:'.SITE_URL.'/login.php'); exit; } }
function requireAdmin(){ if(!isAdmin()){ header('Location:'.SITE_URL.'/index.php'); exit; } }
