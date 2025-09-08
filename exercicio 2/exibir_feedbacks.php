<?php
// Conexão com o banco de dados
$host = 'localhost';
$db   = 'loja_feedback';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

// Buscando todos os feedbacks
$stmt = $pdo->query("SELECT * FROM feedbacks ORDER BY data_envio DESC");
$feedbacks = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Feedbacks de Produtos</title>
<style>
    body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 20px; }
    .feedback { background: #fff; padding: 15px; margin: 10px 0; border-radius: 8px; }
</style>
</head>
<body>
<h2>Todos os Feedbacks</h2>

<?php foreach($feedbacks as $fb): ?>
<div class="feedback">
    <strong>Produto:</strong> <?= htmlspecialchars($fb['produto']) ?><br>
    <strong>Nota:</strong> <?= $fb['nota'] ?>/5<br>
    <strong>Comentário:</strong> <?= nl2br(htmlspecialchars($fb['comentario'])) ?><br>
    <small>Enviado em: <?= $fb['data_envio'] ?></small>
</div>
<?php endforeach; ?>

<a href="feedback.php">Enviar novo feedback</a>
</body>
</html>