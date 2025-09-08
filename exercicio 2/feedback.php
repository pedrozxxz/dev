<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Feedback de Produtos</title>
<link rel="stylesheet" href="style_feedback.css">
</head>
<body>
<h2>Envie seu Feedback</h2>
<form action="processar_feedback.php" method="POST">
    <label>Nome do Produto:</label>
    <input type="text" name="produto" required>

    <label>Nota (1 a 5):</label>
    <select name="nota" required>
        <option value="">Selecione</option>
        <option value="1">1-Horrível</option>
        <option value="2">2-Ruim</option>
        <option value="3">3-Regular</option>
        <option value="4">4-Bom</option>
        <option value="5">5-Incrivel</option>
    </select>

    <label>Comentário:</label>
    <textarea name="comentario" rows="4" required></textarea>

    <button type="submit">Enviar Feedback</button>
</form>
</body>
</html>