<?php
$servername = "localhost";
$username = "root"; // seu usuário do MySQL
$password = ""; // sua senha do MySQL
$dbname = "cadastro_clientes";

// Conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Receber dados
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

// Inserir no banco
$sql = "INSERT INTO clientes (nome, email, telefone) VALUES ('$nome', '$email', '$telefone')";
if ($conn->query($sql) === TRUE) {
    echo "<h2>Cliente cadastrado com sucesso!</h2>";
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}

// Mostrar todos os clientes
$result = $conn->query("SELECT * FROM clientes");

if ($result->num_rows > 0) {
    echo "<h3>Lista de clientes cadastrados:</h3>";
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Data Cadastro</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['nome']."</td>
                <td>".$row['email']."</td>
                <td>".$row['telefone']."</td>
                <td>".$row['data_cadastro']."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum cliente cadastrado ainda.";
}

$conn->close();
?>
