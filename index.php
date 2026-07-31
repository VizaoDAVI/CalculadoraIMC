<?php

function calcularIMC($peso, $altura){
    return $peso / ($altura * $altura);
}

$peso = "";
$altura = "";
$resultado = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $peso = $_POST["peso"] ?? "";
    $altura = $_POST["altura"] ?? "";
    $resultado = calcularIMC($peso, $altura);
}


?>

<form method="POST">
    Peso:
    <input type="number" step="0.01" name="peso" required><br>

    Altura:
    <input type="number" step="0.01" name="altura" required><br>

    <input type="submit">
</form>

<li>Peso: <?php echo htmlspecialchars($peso); ?></li>
<li>Altura: <?php echo htmlspecialchars($altura); ?></li>
<li>Resultado: <?php echo htmlspecialchars($resultado); ?></li>