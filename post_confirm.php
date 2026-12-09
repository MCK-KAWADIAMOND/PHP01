<?php
  require_once 'functions.php';
  // POST送信された値を受け取る。$_POST["name属性"] を使う（未送信なら空文字: ?? ''）
  $my_name = $_POST['name'];
  $my_mail = $_POST['mail'];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <title>POST（受信）</title>
</head>
<body>
  <p>お名前：<?= htmlspecialchars($my_name, ENT_QUOTES,'UTF-8') ?></p>
  <p>Email：<?= htmlspecialchars($my_mail) ?></p>
  <p><a href="post.php">← 入力に戻る（post.php）</a> ／ <a href="index.php">index.php へ戻る</a></p>
</body>
</html>
