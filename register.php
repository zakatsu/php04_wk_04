<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

if (is_logged_in()) {
    header('Location: input.php');
    exit;
}

$errors = [];
$username = trim($_POST['username'] ?? '');
$password = (string) ($_POST['password'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!preg_match('/\A[a-zA-Z0-9_]{3,50}\z/', $username)) {
        $errors[] = 'ユーザーIDは3〜50文字の半角英数字とアンダースコアで入力してください。';
    }

    if (strlen($password) < 8) {
        $errors[] = 'パスワードは8文字以上で入力してください。';
    }

    if (count($errors) === 0) {
        try {
            $pdo = db_connect();
            $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, created_at)
                                   VALUES (:username, :password_hash, NOW())');
            $stmt->bindValue(':username', $username, PDO::PARAM_STR);
            $stmt->bindValue(':password_hash', password_hash($password, PASSWORD_DEFAULT), PDO::PARAM_STR);
            $stmt->execute();

            login_user([
                'id' => $pdo->lastInsertId(),
                'username' => $username,
            ]);

            header('Location: input.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'このユーザーIDはすでに使われています。';
            } else {
                $errors[] = 'ユーザー登録に失敗しました。DB設定とusersテーブルを確認してください。';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録 | ManiArc mini04</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="login.php">
            <span class="brand-mark">M</span>
            <span>ManiArc <small>mini04</small></span>
        </a>
        <nav>
            <a class="nav-link" href="login.php">ログイン</a>
            <a class="nav-link is-current" href="register.php">ユーザー登録</a>
        </nav>
    </header>

    <main class="page-shell auth-shell">
        <section class="intro">
            <p class="eyebrow">CREATE ACCOUNT</p>
            <h1>熱量を、<br>自分の場所に残す。</h1>
        </section>

        <form class="declaration-card auth-card" method="post">
            <div class="card-heading">
                <div>
                    <p class="card-label">SIGN UP</p>
                    <h2>ユーザー登録</h2>
                </div>
                <span class="document-number">AUTH / 04</span>
            </div>

            <?php if (count($errors) > 0): ?>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?= h($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="field">
                <label for="username">
                    <span class="field-number">01</span>
                    ユーザーID
                    <span class="required">必須</span>
                </label>
                <input id="username" name="username" type="text" maxlength="50"
                       value="<?= h($username) ?>" autocomplete="username" required>
            </div>

            <div class="field">
                <label for="password">
                    <span class="field-number">02</span>
                    パスワード
                    <span class="required">8文字以上</span>
                </label>
                <input id="password" name="password" type="password" minlength="8"
                       autocomplete="new-password" required>
            </div>

            <div class="form-footer">
                <a class="text-link" href="login.php">ログインへ戻る</a>
                <button class="primary-button" type="submit">
                    <span>登録する</span>
                    <span aria-hidden="true">→</span>
                </button>
            </div>
        </form>
    </main>

    <footer class="site-footer">
        <span>ManiArc mini04</span>
        <span>YOUR PASSION, ARCHIVED.</span>
    </footer>
</body>
</html>
