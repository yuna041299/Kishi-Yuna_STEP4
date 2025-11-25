<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>入力内容確認</h1>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = $_POST['name'];
        $age = $_POST['age'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $question = $_POST['question'];
        $gender = $_POST['gender'];


        if(!preg_match('/^[ぁ-んァ-ヶ一-龠々ーa-zA-Z]+$/u', $name)) {
        echo '<p>名前は全角ひらがな、全角カタカナ、半角カナ、半角英数字で入力してください。</p>';
        }elseif(!is_numeric($age) || $age < 0 || $age > 150) {
        echo '<p>年齢は0から150までの数字で入力してください。</p>';
        }elseif(!preg_match('/^[0-9\-]+$/', $phone)) {
        echo '<p>電話番号はハイフンを含む数字で入力してください。</p>';
        }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<p>メールアドレスの形式が正しくありません。</p>';
        }elseif(!preg_match('/^[ぁ-んァ-ヶ一-龠々ーa-zA-Z]+$/u', $address)) {
        echo '<p>住所は全角ひらがな、全角カタカナ、半角カナ、半角英数字で入力してください。</p>';
        }else {
            //入力内容を表示
            echo '<p>名前: ' . $name . '</p>';
            echo '<p>年齢: ' . $age . '</p>';
            echo '<p>電話番号: ' . $phone . '</p>';
            echo '<p>メールアドレス: ' . $email . '</p>';
            echo '<p>住所: ' . $address . '</p>';
            echo '<p>質問: ' . $question . '</p>';
            echo '<p>性別: ' . $gender . '</p>';
        }

    }else{
        echo '<p>データが送信されていません。</p>';
    }
    ?>

</body>
</html>