<?php
require_once 'funcs.php';

// フォームから受け取る
$title    = $_POST['title'] ?? '';
$url      = $_POST['url'] ?? '';
$memo     = $_POST['memo'] ?? '';
$category = $_POST['category'] ?? '';

// 必須の項目と、URLの形をチェックする
if ($title === '' || $category === '' || !preg_match('#^https?://#', $url)) {
    exit('タイトル・種類と、https:// で始まるURLを入れてください');
}

// DBに「登録して」と頼む
$pdo = db_conn();
$stmt = $pdo->prepare(
    'INSERT INTO hozon_table (title, url, memo, category) VALUES (:title, :url, :memo, :category)'
);
$stmt->bindValue(':title', $title, PDO::PARAM_STR);
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':memo', $memo, PDO::PARAM_STR);
$stmt->bindValue(':category', $category, PDO::PARAM_STR);
$stmt->execute();

// 終わったら一覧へ移動する
header('Location: select.php');
exit;