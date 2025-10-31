<?php
// conn.php - PDO connection
$DB_HOST = '127.0.0.1';
$DB_NAME = 'grafico_db';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo '<h3>Erro na conexão com o banco de dados.</h3>';
    echo '<p>Verifique as credenciais em <code>conn.php</code> e se o MySQL está rodando (XAMPP).</p>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    exit;
}
?>