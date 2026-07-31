<?php
$host = 'localhost';
$db   = 'moodledb';
$user = 'moodleuser';
$pass = 'Abc123!';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM karaoke_participants ORDER BY created_at DESC");
    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("エラー: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>【主催者用】参加者一覧</title>
</head>
<body>
    <h1>📋 カラオケ大会 参加者一覧（主催者用）</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>お名前</th>
            <th>曲名</th>
            <th>申込日時</th>
        </tr>
        <?php if (!empty($participants)): ?>
            <?php foreach ($participants as $p): ?>
            <tr>
                <td><?php echo htmlspecialchars($p['id']); ?></td>
                <td><?php echo htmlspecialchars($p['name']); ?></td>
                <td><?php echo htmlspecialchars($p['song']); ?></td>
                <td><?php echo htmlspecialchars($p['created_at']); ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">まだ参加申し込みがありません。</td>
            </tr>
        <?php endif; ?>
    </table>
    <br>
    <a href="index.php">◀ 申し込み画面に戻る</a>
</body>
</html>
