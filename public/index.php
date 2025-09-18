<?php
// public/index.php
// --- DB connect ---
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_DATABASE') ?: 'appdb';
$user = getenv('DB_USERNAME') ?: 'appuser';
$pass = getenv('DB_PASSWORD') ?: 'secret';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Throwable $e) {
    http_response_code(500);
    echo "<pre>DB connection failed: " . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
}

// --- Handle POST (insert) ---
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uname = trim($_POST['user'] ?? '');
    if ($uname === '') {
        $msg = 'Please enter a user name.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO `users` (`username`) VALUES (:u)");
        $stmt->execute([':u' => $uname]);
        $msg = 'User added successfully!';
    }
}

// --- Fetch all users ---
$users = $pdo->query("SELECT `ID`,`username` FROM `users` ORDER BY `ID` DESC")->fetchAll();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Simple PHP Users</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #111827;
            --muted: #94a3b8;
            --fg: #e5e7eb;
            --accent: #22c55e;
        }

        * {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Arial, sans-serif
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #111827, #0b1022);
            color: var(--fg);
            min-height: 100vh;
            padding: 24px
        }

        .container {
            max-width: 720px;
            margin: 0 auto
        }

        .card {
            background: rgba(17, 24, 39, .85);
            border: 1px solid #1f2937;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .3)
        }

        h1 {
            font-size: 24px;
            margin: 0 0 12px
        }

        p.muted {
            color: var(--muted);
            margin: 0 0 16px
        }

        form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 12px 0 18px
        }

        input[type=text] {
            flex: 1;
            min-width: 220px;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #334155;
            background: #0b1220;
            color: var(--fg)
        }

        button {
            padding: 12px 16px;
            border-radius: 10px;
            border: 0;
            background: var(--accent);
            color: #062a12;
            font-weight: 700;
            cursor: pointer
        }

        .msg {
            margin: 8px 0 0;
            color: #a7f3d0
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #243244;
            text-align: left
        }

        th {
            color: #cbd5e1;
            font-weight: 600
        }

        .empty {
            color: #94a3b8;
            font-style: italic;
            padding: 8px 0
        }

        .footer {
            opacity: .7;
            font-size: 12px;
            margin-top: 16px
        }

        @media (prefers-color-scheme: light) {
            body {
                background: #f5f7fb;
                color: #0b1022
            }

            .card {
                background: #fff;
                border-color: #e5e7eb
            }

            input[type=text] {
                background: #fff;
                color: #0b1022;
                border-color: #e5e7eb
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <h1>Simple User Form</h1>
            <p class="muted">Add a user to MySQL and list them below.</p>

            <form method="post" autocomplete="off">
                <input type="text" name="user" placeholder="Enter user name…" required />
                <button type="submit">Add</button>
            </form>

            <?php if ($msg): ?>
                <div class="msg"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th style="width:80px">ID</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$users): ?>
                        <tr>
                            <td colspan="2" class="empty">No users yet.</td>
                        </tr>
                        <?php else: foreach ($users as $u): ?>
                            <tr>
                                <td><?= (int)$u['ID'] ?></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                            </tr>
                    <?php endforeach;
                    endif; ?>
                </tbody>
            </table>

            <div class="footer">DB: <?= htmlspecialchars($db) ?>@<?= htmlspecialchars($host) ?>:<?= htmlspecialchars($port) ?></div>
        </div>
    </div>
</body>

</html>