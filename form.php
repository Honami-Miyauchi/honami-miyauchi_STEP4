<!--入力フォームコード-->
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- ↓ CSSファイルを読み込み -->
  <link rel="stylesheet" href="style.css">
  <style>
    input[type="text"],
    select {
      width: 400px;
        }
    input[type="number"],
    select {
      width: 400px;
        }
    input[type="tel"],
    select {
      width: 400px;
        }
    input[type="email"],
    select {
      width: 400px;
        }
  </style>
</head>

<body>

  <div class="container">

<!-- ヘッダーの作成 -->
  <header>
  <h1>フォーム入力</h1>
  </header>

  <form action="conform.php" method="post">
  <div class="form-container">
  <aside>
<!-- セクション：フォーム作成 -->
    <div class="table">
    <section id="section">
        <p></p>
        <tr>
            <th>名前:</th>
            <th><br>
              <input type="text" id="name" name="name" size="40" required
              pattern = "^[ぁ-んァ-ヶー-龥a-zA-Z]+$" /><br>
            </th>
        </tr>
        <p></p>
        <tr>
            <th>年齢:</th>
            <th><br>
              <input 
              type="number" 
              max="150"  min="0"
              id="age" name="age" size="40" required><br>
            </th>
        </tr>
        <p></p>
        <tr>
            <th>電話番号:</th>
            <th><br>
              <input type="tel" 
              id="phone" name="phone" size="40" required
              pattern="^[0-9\-]{10,13}$"><br>
            </th>
        </tr>
        <p></p>
        <tr>
            <th>メールアドレス:</th>
            <th><br>
              <input type="email" 
              id="mail" name="mail" size="40" required><br>
            </th>
        </tr>
        <p></p>
        <tr>
            <th>住所:</th>
            <th><br>
              <input type="text" 
              id="address" name="address" size="40" required
              pattern = "^[ぁ-んァ-ヶー-龥a-zA-Z]+$" /><br>
            </th>
        </tr>
        <p></p>
        <tr>
            <th>質問:</th>
            <th><br>
              <input type="text" 
              id="question" name="question" size="40"><br>
            </th>
        </tr>
        <p></p>
        <tr>
            <th>性別:</th>
            <th><br>
               <select id="gender" name="gender">
                <option value="男性">男性</option>
                <option value="女性">女性</option>
                <option value="その他">その他</option>                
            </select> 
            </th>
        </tr>
        </table>
        <!-- 送信ボタンの作成 -->
        <p></p>
        <button input type="submit">送信
      </button>
      </section>  
      </form>
  </aside>
  </div>
  </div>
</div>
</body>
</html>