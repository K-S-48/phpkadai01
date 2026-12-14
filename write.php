<?php
    $nickname = $_POST['nickname'];
    $age = $_POST['age'];
    $score = $_POST['score'];
    $comment =$_POST['comment'];

    $file = fopen("data/data.csv", "a");
            fputcsv($file,  [$nickname, $age, $score, $comment], ',', '"', '');
            fclose($file);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アンケート登録</title>
</head>
<body>
    <h1>登録できました！</h1>
        <p>
            <a href="read.php">一覧を見る</a> ／
            <a href="input.php">入力に戻る</a> 
        </p>
</body>
</html>