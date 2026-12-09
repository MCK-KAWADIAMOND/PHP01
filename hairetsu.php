<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <title>配列</title>
</head>
<body>
  <?php
    // 配列 $fruits に「りんご」「みかん」「バナナ」を入れる（array を使う）
    $fruits = array('りんご','みかん','ばなな');
  

    // var_dump で $fruits の中身を確認する
    var_dump($fruits);

    // $fruits[0] を echo で出力する（インデックスは 0 始まり）
    echo "<br>";
    echo $fruits[0];

    // $fruits[] = ... で末尾に「オレンジ」を追加し、もう一度 var_dump で確認する
   echo $fruits[2];

  ?>
  <p><a href="index.php">← index.php へ戻る</a></p>
</body>
</html>
