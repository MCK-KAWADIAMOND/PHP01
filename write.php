<?php
  // input.php から POST で受け取る（name / mail / score / comment）
  $name    = $_POST['name'];
  $mail    = $_POST['mail'];
  $score   = $_POST['score'];
  $comment = $_POST['comment'];

  // カンマ区切りの1行を作る（末尾に改行 "\n"）
    $line = $name . ',' . $mail . ',' . $score . ',' . $comment . "\n" ;

  // data/data.csv を追記モード("a")で開いて、$line を書き込み、閉じる
  // 流れ: fopen("data/data.csv", "a") → 失敗チェック → fwrite → fclose
    $file = fopen("data/data.csv","a");
    fwrite($file,$line);
    fclose($file);

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <title>登録完了</title>
</head>
<body>
  <h1>登録しました。</h1>
  <p>
    <a href="read.php">一覧を見る（read.php）</a> ／
    <a href="input.php">入力に戻る（input.php）</a> ／
    <a href="index.php">index.php へ戻る</a>
  </p>
</body>
</html>
