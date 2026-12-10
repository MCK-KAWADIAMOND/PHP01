<?php
  require_once 'functions.php';
  // data/data.csv を読み込みモード("r")で開く
  // 流れ: $file = fopen("data/data.csv", "r"); → 失敗したら exit でメッセージ
    $file = fopen("data.csv","r");
//読み込み失敗した場合の処理
// exit()は、そこで処理を止める&（）の中を表示する
    if($file == false){
      exit('data/data.csvが読み込めません!');
    };

?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>アンケート一覧</title>
<a href="input.php">入力フォーム（input.php）</a>
<style>
  body {
    font-family: sans-serif;
    background-color: #f4f5f7;
    padding: 20px;
  }

  /* 1つの列（ボード） */
  .column {
    background-color: #ebecf0;
    border-radius: 8px;
    width: 300px;
    padding: 12px;
  }
  .column h3 {
    margin-top: 0;
    font-size: 16px;
    color: #172b4d;
  }

  /* タスクカード */
  .card {
    background-color: white;
    border-radius: 4px;
    padding: 12px;
    margin-bottom: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
  }
</style>
</head>
<body>

  <!-- 列は1つだけ -->
  <div class="column" id="taskList">
    <h3>アンケート一覧</h3>
    <td>
  <tr>お名前</tr>
  <tr>/Email</tr>
  <tr>/満足度</tr>
  <tr>/感想</tr>
</td>
  </div>

<script>
  // 1. 表示したいタスクの配列
let tasks = [
    <?php
      while (!feof($file)) {
        $task = trim(fgets($file));
        if ($task !== "") {
          $data = explode(",", $task);
          $recode = implode(" ", $data);
          // 1列目($data[0])をカードタイトルにする場合（json_encodeで安全に文字列化）
          echo json_encode($recode, JSON_UNESCAPED_UNICODE) . ",";
        }
      }
      fclose($file);
    ?>
  ];
// 2. 列の要素を取得
  const column = document.getElementById('taskList');

  // 3. カードを1枚作って列に追加する関数（名前付き）
  function addCard(title) {
    const card = document.createElement('div');
    card.className = 'card';
    card.textContent = title;

    column.appendChild(card);
  }

  // 4. カードを追加
  tasks.forEach(addCard);
</script>

</body>
</html>