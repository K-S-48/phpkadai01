<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アプリ利用アンケート</title>
</head>
<body>
    <h1>アプリ利用アンケート</h1>
    <form action="write.php" method="post">
        <p>ニックネーム<span style="color: red;">※</span>: <input type="text" name="nickname" required></p>
        <div>
            年代<span style="color: red;">※</span>:<br>
            <label><input type="radio" name="age" value="10代" required> 10代</label><br>
            <label><input type="radio" name="age" value="20代"> 20代</label><br>
            <label><input type="radio" name="age" value="30代"> 30代</label><br>
            <label><input type="radio" name="age" value="40代"> 40代</label><br>
            <label><input type="radio" name="age" value="50代以上"> 50代以上</label>
        </div>
        <p>満足度<span style="color: red;">※</span>:
        <select name="score" required>
            <option value="">選んでください</option>
            <option value="5">5 とても満足</option>
            <option value="4">4 満足</option>
            <option value="3">3 普通</option>
            <option value="2">2 やや不満</option>
            <option value="1">1 不満</option>
        </select>
        </p>
        <p>感想・要望:</p>
        <textarea name="comment" id=""></textarea>
        <p><input type="submit" value="送信"></p>
    </form>
    <p><a href="read.php">登録一覧を見る</a></p>


</body>
</html>