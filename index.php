<?php
$host = 'localhost';
$db   = 'moodledb';
$user = 'moodleuser';
$pass = 'Abc123!';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $song = trim($_POST['song'] ?? '');

    if ($name !== '' && $song !== '') {
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
            $stmt = $pdo->prepare("INSERT INTO karaoke_participants (name, song) VALUES (?, ?)");
            $stmt->execute([$name, $song]);
            $message = "申し込みが完了しました！";
        } catch (PDOException $e) {
            $message = "エラー: " . $e->getMessage();
        }
    } else {
        $message = "名前と曲目を両方入力してください。";
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>カラオケ大会 参加申し込み</title>
</head>
<body>
    <h1>🎤 カラオケ大会 参加申し込み</h1>
    <?php if ($message): ?>
        <p style="color: blue;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <p>お名前: <input type="text" name="name" required></p>
        <p>歌う曲名: <input type="text" name="song" required></p>
        <button type="submit">申し込む</button>
    </form>
    <hr>
    <p><a href="admin.php">【主催者用】参加者一覧を見る</a></p>
</body>
</html>
