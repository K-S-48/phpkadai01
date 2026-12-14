<?php
    function h($s) {
     return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アンケート結果一覧</title>
</head>
<body>
    <h1>アンケート結果一覧</h1>
    <table border="1" cellpadding="6">
    <tr><th>ニックネーム</th><th>年代</th><th>満足度</th><th>感想・要望</th></tr>
    <?php
    $count = ["10代" => 0, "20代" => 0, "30代" => 0, "40代" => 0, "50代以上" => 0];
    if (!file_exists("data/data.csv")) {
        echo '<tr><td colspan="4">まだ回答がありません</td></tr>';
    } else {
       $file = fopen("data/data.csv" ,"r");
        while(($row = fgetcsv($file, null, ',', '"', ''))!== false){
            echo "<tr>";
            echo "<td>". h($row[0]). "</td>";
            echo "<td>". h($row[1]). "</td>";
            echo "<td>". h($row[2]). "</td>";
            echo "<td>". nl2br(h($row[3])). "</td>";
            echo "</tr>";
            $age = $row[1];
        if (isset($count[$age])) {
            $count[$age]++;
        }
        }
        fclose($file);
    }
    ?>
    </table>
    <h2>年代別の回答人数</h2>
    <?php
    foreach ($count as $label => $num) {
        $width = $num * 40;
        echo "<div style='display: flex; align-items: center; margin-bottom: 8px;'>";
        echo "<span style='width: 90px;'>" . $label . "</span>";
        echo "<div style='width: " . $width . "px; height: 20px; background: #378ADD; margin-right: 8px;'></div>";
        echo $num . "人";
        echo "</div>";
    }
    ?>
    <p><a href="input.php">← 入力に戻る</a></p>
</body>
</html>