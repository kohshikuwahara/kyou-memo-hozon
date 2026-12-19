<?php
require_once __DIR__ . '/config.php';

// 画面に出す文字を無害にする（前回と同じ）
function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// DBにつなぐ
function db_conn() {
    try {
        $pdo = new PDO('mysql:dbname=' . DB_NAME . ';charset=utf8mb4;host=' . DB_HOST, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        exit('DBにつなげませんでした');
    }
}