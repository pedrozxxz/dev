<?php
// Conexão com banco
$host = "localhost";
$user = "root"; 
$pass = ""; 
$dbname = "sistema_reserva";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Pegar dados do formulário
$nome = $_POST['nome'] ?? '';
$data = $_POST['data'] ?? '';
$horario = $_POST['horario'] ?? '';

if ($nome && $data && $horario) {
    // Inserir no banco
    $sql = "INSERT INTO reservas (nome_solicitante, data_reuniao, horario) 
            VALUES ('$nome', '$data', '$horario')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Reserva confirmada!</h2>";
        echo "<p><strong>Solicitante:</strong> $nome</p>";
        echo "<p><strong>Data:</strong> $data</p>";
        echo "<p><strong>Horário:</strong> $horario</p>";
    } else {
        echo "Erro: " . $sql . "<br>" . $conn->error;
    }
}

// Exibir todas as reservas
echo "<h3>Reservas já feitas:</h3>";

$result = $conn->query("SELECT * FROM reservas ORDER BY data_reuniao, horario");

if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>Solicitante</th>
                <th>Data</th>
                <th>Horário</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['nome_solicitante']}</td>
                <td>{$row['data_reuniao']}</td>
                <td>{$row['horario']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>Nenhuma reserva encontrada.</p>";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Reserva de Sala</title>
    <link rel="stylesheet" href="style.css">
</head>