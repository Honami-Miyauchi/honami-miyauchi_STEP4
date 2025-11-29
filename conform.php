<!--受け取りコード-->
<?php
    //名前
    $name = $_POST["name"];
    function escape1($str)
    {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }

    //年齢
    $age = $_POST["age"];
    function escape2($value)
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
    
    //電話番号
    $phone = $_POST["phone"];
    function escape3($value)
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    //メールアドレス
    $mail = $_POST["mail"];
    function escape4($str)
    {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }

    //住所
    $address = $_POST["address"];
    function escape5($str)
    {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }

    //質問
    $question = $_POST["question"];
    function escape6($str)
    {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }

    //性別
    $gender = $_POST["gender"];
    function escape7($str)
    {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <th>
    <h1>入力結果</h1>
    </th>
    <br>名前:<?= escape1($name) ?></br>
    <br>年齢:<?= escape2($age) ?></br>
    <br>電話番号:<?= escape3($phone) ?></br>
    <br>メールアドレス:<?= escape4($mail) ?></br>
    <br>住所:<?= escape5($address) ?></br>
    <br>質問:<?= escape6($question) ?></br>
    <br>性別:<?= escape7($gender) ?></br>
</body>
</html>