<?php
require_once 'funcs.php';

// DBに「新しい順に全部見せて」と頼む
$pdo = db_conn();
$stmt = $pdo->query('SELECT * FROM hozon_table ORDER BY created_at DESC');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>保存した記事</title>
  <style>
    body { font-family: sans-serif; max-width: 600px; margin: 24px auto; padding: 0 16px; }
    .card { border: 1px solid #ddd; border-radius: 8px; padding: 12px 16px; margin-bottom: 12px; }
    .tag { display: inline-block; background: #eef; border-radius: 4px; padding: 2px 8px; font-size: 13px; }
    .date { color: #888; font-size: 13px; }
  </style>
</head>
<body>
  <h1>保存した記事</h1>
  <p><a href="index.php">＋ 新しく保存する</a></p>

  <?php if (count($rows) === 0): ?>
    <p>まだ保存した記事はありません。</p>
  <?php endif; ?>

  <?php foreach ($rows as $row): ?>
    <div class="card">
      <span class="tag"><?= h($row['category']) ?></span>
      <h3><a href="<?= h($row['url']) ?>" target="_blank" rel="noopener"><?= h($row['title']) ?></a></h3>
      <p><?= nl2br(h($row['memo'])) ?></p>
      <p class="date"><?= h($row['created_at']) ?></p>
    </div>
  <?php endforeach; ?>
</body>
</html>