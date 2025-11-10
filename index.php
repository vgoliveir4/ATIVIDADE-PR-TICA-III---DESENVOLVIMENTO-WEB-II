<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Buscar País</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
        }
        img {
            width: 200px;
            margin-top: 15px;
        }
        form {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<h2>Buscar informações de um país</h2>

<form method="GET">
    <input type="text" name="pais" placeholder="Digite o nome do país" required>
    <button type="submit">Buscar</button>
</form>

<?php
if (isset($_GET['pais'])) {
    $pais = urlencode($_GET['pais']);
    $url = "https://restcountries.com/v3.1/name/$pais";

    $response = @file_get_contents($url);

    if ($response === FALSE) {
        echo "<p>Não foi possível obter dados do país.</p>";
    } else {
        $data = json_decode($response, true);

        if (isset($data[0])) {
            $paisInfo = $data[0];
            $nome = $paisInfo['name']['common'] ?? 'Desconhecido';
            $capital = $paisInfo['capital'][0] ?? 'Desconhecida';
            $regiao = $paisInfo['region'] ?? 'Desconhecida';
            $populacao = number_format($paisInfo['population'] ?? 0, 0, ',', '.');
            $bandeira = $paisInfo['flags']['png'] ?? '';

            echo "<h3>Informações sobre: $nome</h3>";
            echo "<p><strong>Capital:</strong> $capital</p>";
            echo "<p><strong>Região:</strong> $regiao</p>";
            echo "<p><strong>População:</strong> $populacao habitantes</p>";
            if ($bandeira) {
                echo "<img src='$bandeira' alt='Bandeira de $nome'>";
            }
        } else {
            echo "<p>País não encontrado.</p>";
        }
    }
}
?>

</body>
</html>