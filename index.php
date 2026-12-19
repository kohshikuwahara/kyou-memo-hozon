<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>気になる記事を保存</title>
  <style>
    body { font-family: sans-serif; max-width: 600px; margin: 24px auto; padding: 0 16px; }
    label { display: block; margin-top: 16px; font-weight: bold; }
    input, textarea, select { width: 100%; padding: 8px; font-size: 16px; box-sizing: border-box; }
    button { margin-top: 20px; padding: 10px 24px; font-size: 16px; }
  </style>
</head>
<body>
  <h1>気になる記事を保存</h1>
  <form action="insert.php" method="post">
    <label>タイトル</label>
    <input type="text" name="title" required>

    <label>URL</label>
    <input type="url" name="url" placeholder="https://" required>

    <label>種類</label>
    <select name="category" required>
      <option value="記事">記事</option>
      <option value="相談先">相談先</option>
      <option value="学びの場">学びの場</option>
      <option value="掲示板">掲示板</option>
    </select>

    <label>メモ（なぜ保存したか）</label>
    <textarea name="memo" rows="4"></textarea>

    <button type="submit">保存する</button>
  </form>
  <p><a href="select.php">保存した記事を見る</a></p>
</body>
</html>