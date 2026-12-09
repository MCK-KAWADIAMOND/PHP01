<?php
  require_once 'functions.php';
  // GET送信された値を受け取る。$_GET["name属性"] を使う（未送信なら空文字: ?? ''）
  $my_name = $_GET['name'];
  $my_mail = $_GET['mail'];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <title>GET（受信）</title>
</head>
<body>
  <p>お名前：<?php echo $my_name; ?></p>
  <p>Email：<?=  $my_mail ?></p>
  <p><a href="get.php">← 入力に戻る（get.php）</a> ／ <a href="index.php">index.php へ戻る</a></p>
</body>
</html>
