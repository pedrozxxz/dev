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

// Recebendo dados do formulário
$produto = $_POST['produto'] ?? '';
$nota = $_POST['nota'] ?? '';
$comentario = $_POST['comentario'] ?? '';

if($produto && $nota && $comentario){
    $stmt = $pdo->prepare("INSERT INTO feedbacks (produto, nota, comentario) VALUES (?, ?, ?)");
    $stmt->execute([$produto, $nota, $comentario]);
    echo "<h2>Obrigado pelo seu feedback!</h2>";
    echo "<a href='exibir_feedbacks.php'>Ver todos os feedbacks</a>";
} else {
    echo "Todos os campos são obrigatórios.";
}
?>