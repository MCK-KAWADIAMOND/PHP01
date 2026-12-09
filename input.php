<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <title>アンケート入力</title>
</head>
<body>
  <h1>アンケート入力</h1>
  <form action="write.php" method="post">
    <p>お名前: <input type="text" name="name"></p>
    <p>Email: <input type="text" name="mail"></p>
    <p>満足度:
      <select name="score">
        <option value="5">5 とても満足</option>
        <option value="4">4 満足</option>
        <option value="3">3 普通</option>
        <option value="2">2 やや不満</option>
        <option value="1">1 不満</option>
      </select>
    </p>
    <p>感想: <input type="text" name="comment" size="40"></p>
    <p><input type="submit" value="送信"></p>
  </form>
  <p><a href="read.php">登録一覧を見る（read.php）</a> ／ <a href="index.php">index.php へ戻る</a></p>
</body>
</html>
