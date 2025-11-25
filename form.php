<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>フォーム入力</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>フォーム入力</h1>
    <main>
        <form action="conform.php" method="POST">
            <label for="name">名前:</label>
            <input type="text" id="name" name="name" rows="1" cols="50"><br><br>

            <label for="age">年齢:</label>
            <input type="number" id="age" name="age" rows="1" cols="50"><br><br>
        
            <label for="phone">電話番号:</label>
            <input type="text" id="phone" name="phone" rows="1" cols="50"><br><br>
        
            <label for="email">メールアドレス:</label>
            <input type="text" id="email" name="email" rows="1" cols="50"><br><br>
        
            <label for="address">住所:</label>
            <input type="text" id="address" name="address" rows="1" cols="50"><br><br>

            <label for="question">質問:</label>
            <input type="text" id="question" name="question" rows="1" cols="50"><br><br>
        
            <label class="td-title" for="gender">性別:</label>
                <select id="gender" name="gender">
                    <option value="男性">男性</option>
                    <option value="女性">女性</option>
                    <option value="どちらでもない">どちらでもない</option>
                </select><br><br>
        
            <button type="submit">送信</button>

        </form>
    </main>
</body>
</html>