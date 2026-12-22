<?php

$dbname = "kari";
$host = "localhost";
$password = "";   
$username = "root";

function connectdb(){
    global $dbname, $password, $username, $host;
    try {

        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",$username,$password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;
        
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        die("Service momentanément indisponible. Réessayez plus tard.");
        }
}

function redirection($url):void{
    header("Location: $url");
    exit;
}
function e($value): string{
    return htmlspecialchars((string) $value , ENT_QUOTES, 'UTF-8');
}