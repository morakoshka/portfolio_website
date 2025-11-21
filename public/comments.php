<?php
require __DIR__ . '/../src/config.php';
session_start();

// Helpers
function isLogged() { return !empty($_SESSION['user_id']); }
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$err = '';
$info = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        $username = trim($_POST['username'] ?? '');
        $pass = $_POST['password'] ?? '';
        if ($username === '' || $pass === '') { $err = 'Username and password are required.'; }
        else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
            try {
                $stmt->execute([$username, $hash]);
                $info = 'Registration complete. You can now log in.';
            } catch (PDOException $e) {
                $err = 'Could not register (username already exists?).';
            }
        }
    }

    if ($action === 'login') {
        $username = trim($_POST['username'] ?? '');
        $pass = $_POST['password'] ?? '';
        if ($username === '' || $pass === '') { $err = 'Username and password are required.'; }
        else {
            $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $u = $stmt->fetch();
            if ($u && password_verify($pass, $u['password_hash'])) {
                $_SESSION['user_id'] = $u['id'];
                $_SESSION['username'] = $username;
                $info = 'Logged in.';
            } else {
                $err = 'Invalid username or password.';
            }
        }
    }

    if ($action === 'logout') {
        session_unset();
        session_destroy();
        session_start();
        $info = 'Logged out.';
    }

    if ($action === 'comment') {
        if (!isLogged()) { $err = 'You must be logged in to comment.'; }
        else {
            $image_id = intval($_POST['image_id'] ?? 0) ?: null;
            $parent_id = intval($_POST['parent_id'] ?? 0) ?: null;
            $content = trim($_POST['content'] ?? '');
            if ($content === '') { $err = 'Comment cannot be empty.'; }
            else {
                $stmt = $pdo->prepare("INSERT INTO comments (user_id, image_id, parent_id, content) VALUES (?, ?, ?, ?)");
                $stmt->execute([ $_SESSION['user_id'], $image_id, $parent_id, $content ]);
                $info = 'Comment posted.';
            }
        }
    }
}

// Fetch images for selector (optional)
$images = $pdo->query("SELECT id, COALESCE(title, name) AS title FROM images ORDER BY created_at DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent comments with user and image info (latest 100)
$comments = $pdo->query("
    SELECT c.id, c.user_id, c.image_id, c.parent_id, c.content, c.created_at,
           u.username,
           i.title AS image_title, i.name AS image_name
    FROM comments c
    JOIN users u ON u.id = c.user_id
    LEFT JOIN images i ON i.id = c.image_id
    ORDER BY c.created_at DESC
    LIMIT 200
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Comentarios</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <section class="panel upload-panel" style="max-width:900px; margin-top:18px;">
        <header class="panel-head">
            <h2>Comments</h2>
            <p class="muted">Log in to leave a comment on artwork.</p>
        </header>

        <?php if ($err): ?><div class="notice error"><?= h($err) ?></div><?php endif; ?>
        <?php if ($info): ?><div class="notice"><?= h($info) ?></div><?php endif; ?>

        <div class="auth-row" style="display:flex; gap:12px; align-items:flex-start; flex-wrap:wrap;">
            <?php if (!isLogged()): ?>
                <form class="auth form-inline" method="post" style="min-width:220px;">
                    <input type="hidden" name="action" value="login">
                    <label class="field"><span class="field-label">Username</span><input name="username" required></label>
                    <label class="field"><span class="field-label">Password</span><input name="password" type="password" required></label>
                    <div class="form-actions"><button class="btn primary" type="submit">Log In</button></div>
                </form>

                <form class="auth form-inline" method="post" style="min-width:220px;">
                    <input type="hidden" name="action" value="register">
                    <label class="field"><span class="field-label">New Username</span><input name="username" required></label>
                    <label class="field"><span class="field-label">Password</span><input name="password" type="password" required></label>
                    <div class="form-actions"><button class="btn" type="submit">Register</button></div>
                </form>
            <?php else: ?>
                <div style="min-width:220px;">
                    <div style="font-weight:700; margin-bottom:6px;">Logged in as <?= h($_SESSION['username']) ?></div>
                    <form method="post"><input type="hidden" name="action" value="logout"><button class="btn ghost" type="submit">Log Out</button></form>
                </div>
            <?php endif; ?>

            <div style="flex:1 1 320px; min-width:260px;">
                <form method="post" class="upload-form" novalidate>
                    <input type="hidden" name="action" value="comment">
                    <label class="field">
                        <span class="field-label">Select Artwork (optional)</span>
                        <select name="image_id">
                            <option value="">— Global / No Artwork —</option>
                            <?php foreach($images as $img): ?>
                                <option value="<?= (int)$img['id'] ?>"><?= h($img['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="field">
                        <span class="field-label">Your Comment</span>
                        <textarea name="content" rows="4" placeholder="Write here..." required></textarea>
                    </label>

                    <div class="form-actions">
                        <button class="btn primary" type="submit">Post Comment</button>
                    </div>
                </form>
            </div>
        </div>

        <hr style="margin:18px 0;border:none;border-top:1px solid rgba(255,255,255,0.03);" />

        <section>
            <h3 style="margin:0 0 12px 0;">Recent Comments</h3>
            <div class="comments-list">
                <?php if (!$comments): ?><p class="muted">No comments yet.</p><?php endif; ?>
                <?php foreach($comments as $c): ?>
                    <article class="comment">
                        <div class="comment-meta">
                            <strong><?= h($c['username']) ?></strong>
                            <span class="muted"> • <?= h(date('Y-m-d H:i', strtotime($c['created_at']))) ?></span>
                            <?php if ($c['image_id']): ?>
                                <span class="muted"> • en <em><?= h($c['image_title'] ?: $c['image_name'] ?: 'obra') ?></em></span>
                            <?php endif; ?>
                        </div>
                        <div class="comment-body"><?= nl2br(h($c['content'])) ?></div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </section>
</main>
</body>
</html>