<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <title>変数</title>
</head>
<body>
  <?php
    // 変数 $my_name に名前を入れて echo で出力する（変数は頭に $ を付ける）
    $my_name = 'kawaguchi';
    echo $my_name;
    // 数値の 10 を変数 $int_age に入れる
    $int_age =10;

    // 文字列の "10" を変数 $str_age に入れる
    $str_age="10";

    // var_dump で $int_age と $str_age の「型と中身」をそれぞれ確認する
    var_dump($int_age);
    var_dump($str_age);

  ?>
  <p><a href="index.php">← index.php へ戻る</a></p>
</body>
</html>
