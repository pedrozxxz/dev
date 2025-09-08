<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Reserva de Sala</title>
    <link rel="stylesheet" href="style_reserva.css">
</head>
<body>
    <div class="container">
        <h2>Reserva de Sala de Reunião</h2>
        <form action="processar_reserva.php" method="POST">
            <label for="nome">Nome do Solicitante:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="data">Data da Reunião:</label>
            <input type="date" id="data" name="data" required>

            <label for="horario">Horário da Reunião:</label>
            <input type="time" id="horario" name="horario" required>

            <button type="submit">Reservar</button>
        </form>
    </div>
</body>
</html>