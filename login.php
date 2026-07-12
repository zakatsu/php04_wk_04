<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

if (is_logged_in()) {
    header('Location: input.php');
    exit;
}

$errors = [];
$username = trim($_POST['username'] ?? '');
$next = $_POST['next'] ?? $_GET['next'] ?? 'input.php';

if (!is_string($next)
    || $next === ''
    || preg_match('/[\r\n]/', $next)
    || preg_match('/\A(?:https?:)?\/\//i', $next)
) {
    $next = 'input.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $errors[] = 'ユーザーIDとパスワードを入力してください。';
    }

    if (count($errors) === 0) {
        try {
            $pdo = db_connect();
            $stmt = $pdo->prepare('SELECT id, username, password_hash
                                   FROM users
                                   WHERE username = :username');
            $stmt->bindValue(':username', $username, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch();

            if ($user !== false && password_verify($password, $user['password_hash'])) {
                login_user($user);
                header('Location: ' . $next);
                exit;
            }

            $errors[] = 'ユーザーIDまたはパスワードが違います。';
        } catch (PDOException $e) {
            $errors[] = 'ログインに失敗しました。DB設定とusersテーブルを確認してください。';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン | ManiArc mini04</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="login.php">
            <span class="brand-mark">M</span>
            <span>ManiArc <small>mini04</small></span>
        </a>
        <nav>
            <a class="nav-link is-current" href="login.php">ログイン</a>
            <a class="nav-link" href="register.php">ユーザー登録</a>
        </nav>
    </header>

    <main class="page-shell auth-shell">
        <section class="intro">
            <p class="eyebrow">LOGIN</p>
            <h1>あなたの熱量アーカイブへ。</h1>
        </section>

        <form class="declaration-card auth-card" method="post">
            <input type="hidden" name="next" value="<?= h($next) ?>">

            <div class="card-heading">
                <div>
                    <p class="card-label">SIGN IN</p>
                    <h2>ログイン</h2>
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
                    <span class="required">必須</span>
                </label>
                <input id="password" name="password" type="password"
                       autocomplete="current-password" required>
            </div>

            <div class="form-footer">
                <a class="text-link" href="register.php">新しく登録する</a>
                <button class="primary-button" type="submit">
                    <span>ログインする</span>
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
