<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Resultado</title>

    <style>
        body {
    font-family: 'Courier New', monospace;
    background: #ececec;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Caixa da nota */
.nota {
    background: #fff;
    width: 350px;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    border-top: 8px solid #333;
}

/* Título */
.nota h3 {
    text-align: center;
    border-bottom: 1px dashed #000;
    padding-bottom: 10px;
    margin-bottom: 15px;
}

/* Linhas */
.nota p {
    margin: 5px 0;
}

/* Detalhes */
.detalhes {
    border-top: 1px dashed #000;
    border-bottom: 1px dashed #000;
    padding: 10px 0;
    margin: 10px 0;
}

/* Total */
.total {
    font-weight: bold;
    font-size: 18px;
    margin-top: 10px;
}

/* Prazo */
.prazo {
    margin-top: 10px;
}

/* Botão voltar */
.voltar {
    display: block;
    text-align: center;
    margin-top: 15px;
    text-decoration: none;
    background: #333;
    color: white;
    padding: 8px;
    border-radius: 5px;
}

.voltar:hover {
    background: black;
}
    </style>

<body>

<?php

if (!isset($_POST['nome'])) {
    echo "Acesse pelo formulário!";
    exit;
}

$nome = $_POST['nome'];
$valor = $_POST['valor'];
$peso = $_POST['peso'];
$distancia = $_POST['distancia'];
$produto = $_POST['produto'];
$entrega = $_POST['entrega'];

$frete = 0;
$detalhes = "";

// FRETE GRÁTIS
if ($valor > 500) {
    $frete = 0;
    $detalhes .= "Frete grátis (compra acima de R$500)<br>";
} else {

    switch ($entrega) {

        case "economica":
            if ($peso <= 5) {
                $frete += 10;
                $detalhes .= "Base: R$10<br>";
            } else {
                $frete += 20;
                $detalhes .= "Base: R$20<br>";
            }

            if ($distancia > 100) {
                $frete += 10;
                $detalhes .= "Distância >100km: +R$10<br>";
            }
        break;

        case "normal":
            if ($peso <= 5) {
                $frete += 20;
                $detalhes .= "Base: R$20<br>";
            } elseif ($peso <= 10) {
                $frete += 35;
                $detalhes .= "Base: R$35<br>";
            } else {
                $frete += 50;
                $detalhes .= "Base: R$50<br>";
            }

            if ($distancia > 100) {
                $frete += 15;
                $detalhes .= "Distância >100km: +R$15<br>";
            }
        break;

        case "expressa":
            $frete += 50;
            $detalhes .= "Base: R$50<br>";

            if ($peso > 10) {
                $frete += 20;
                $detalhes .= "Peso >10kg: +R$20<br>";
            }

            if ($distancia > 100) {
                $frete += 20;
                $detalhes .= "Distância >100km: +R$20<br>";
            }
        break;
    }

    // KM EXTRA
    if ($distancia > 200) {
        $extra = $distancia - 200;
        $frete += $extra;
        $detalhes .= "Km extra ($extra): +R$ $extra<br>";
    }

    // FRÁGIL
    if ($produto == "fragil") {
        $frete += 15;
        $detalhes .= "Produto frágil: +R$15<br>";
    }
}

// PRAZO
if ($entrega == "economica") {
    if ($distancia <= 50) $prazo = "3 dias";
    elseif ($distancia <= 200) $prazo = "5 dias";
    else $prazo = "8 dias";
}

if ($entrega == "normal") {
    if ($distancia <= 50) $prazo = "2 dias";
    elseif ($distancia <= 200) $prazo = "4 dias";
    else $prazo = "6 dias";
}

if ($entrega == "expressa") {
    if ($distancia <= 100) $prazo = "1 dia";
    else $prazo = "2 dias";
}

?>

<div class="nota">
    <h3>Nota Fiscal</h3>

    Nome: <?php echo $nome; ?><br>
    Valor da compra: R$ <?php echo $valor; ?><br><br>

    <strong>Detalhes:</strong><br>
    <?php echo $detalhes; ?><br>

    <strong>Total do Frete:</strong> R$ <?php echo $frete; ?><br>
    <strong>Prazo:</strong> <?php echo $prazo; ?>
</div>

</body>
</html>