
<?php

$dbname = "kari";
$password = "";
$username = "root";
$host = "localhost";

function db(){
    global $dbname, $password, $username, $host;

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;

    } catch (PDOException $th) {
        http_response_code(500);
        die("Database connection failed.");
    }
}

function redirect($url): void {
    header("Location: $url");
    exit;
}

function e($input): string {
    return htmlspecialchars((string)$input, ENT_QUOTES, 'UTF-8');
}
