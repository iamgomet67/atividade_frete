<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Frete</title>
<style>
    body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #4facfe, #00f2fe);
    margin: 0;
    padding: 0;
    text-align: center;
}

h2 {
    color: white;
    margin-top: 40px;
}

form {
    background: white;
    display: inline-block;
    padding: 30px;
    margin-top: 20px;
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
    text-align: left;
    width: 300px;
}

input, select {
    width: 100%;
    padding: 8px;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
}

input:focus, select:focus {
    border-color: #4facfe;
}

button {
    width: 100%;
    padding: 10px;
    background: #4facfe;
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #0077ff;
}
</style>
<link rel="style.css" href="css/estilo.css">
</head>
<body>

<h2>Simulador de Frete</h2>

<form action="processa.php" method="POST">

    Nome:<br>
    <input type="text" name="nome" required><br><br>

    Valor da compra:<br>
    <input type="number" name="valor" required><br><br>

    Peso (kg):<br>
    <input type="number" name="peso" required><br><br>

    Distância (km):<br>
    <input type="number" name="distancia" required><br><br>

    Tipo de produto:<br>
    <select name="produto">
        <option value="normal">Normal</option>
        <option value="fragil">Frágil</option>
    </select><br><br>

    Tipo de entrega:<br>
    <select name="entrega">
        <option value="economica">Econômica</option>
        <option value="normal">Normal</option>
        <option value="expressa">Expressa</option>
    </select><br><br>

    <button type="submit">Calcular</button>

</form>

</body>
</html>