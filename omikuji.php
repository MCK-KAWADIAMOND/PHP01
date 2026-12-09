<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <title>おみくじ</title>
</head>
<body>
  <?php
    // 1〜5 のランダムな整数を作る（rand を使って $randNum に入れる）
      $randNum = rand(1,5);

    // $randNum の値によって 大吉／中吉／小吉／吉／凶 を出し分ける
    // if / elseif / else を使う
    if($randNum==5){
      echo "大吉";
    }elseif($randNum < 2){
      echo "吉";
    }else{
      echo"大凶";
    };

  ?>
  <p><a href="index.php">← index.php へ戻る</a></p>
</body>
</html>
