<?php
  require_once 'functions.php';
  // data/data.csv を読み込みモード("r")で開く
  // 流れ: $file = fopen("data/data.csv", "r"); → 失敗したら exit でメッセージ
    $file = fopen("data/data.csv","r");
//読み込み失敗した場合の処理
// exit()は、そこで処理を止める&（）の中を表示する
    if($file == false){
      exit('data/data.csvが読み込めません!');
    };

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <title>アンケート一覧</title>
</head>
<body>
  <h1>アンケート一覧</h1>
  <table border="1" cellpadding="6">
    <tr><th>お名前</th><th>Email</th><th>満足度</th><th>感想</th></tr>
    <?php
      // data.csv を1行ずつ読み込み、explode で分割して表の行として出力する
      // 流れ: while (!feof($file)) { fgets で1行 → trim → explode(",", ...) → echo "<tr>...</tr>" }
      //       h() でエスケープしてから表示する。最後に fclose($file);
      
      while(!feof($file)){      // eof　end of file　の意味
        $line = fgets($file);
        echo $line;
      }
      fclose($file);
    ?>
  </table>
  <p><a href="input.php">← 入力に戻る（input.php）</a> ／ <a href="index.php">index.php へ戻る</a></p>
</body>
</html>
