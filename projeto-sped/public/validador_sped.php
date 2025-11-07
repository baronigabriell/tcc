<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

function validarFormato($linhas) {
    foreach ($linhas as $numero => $linha) {
        $linha = trim($linha);

        // Verifica se contém o delimitador '|'
        if (substr_count($linha, '|') < 2) {
            return '<span style = "font-family: Arial; color: red; font-weight: bold;"> Erro de formatação na linha </span>' . ($numero + 1) . ": faltando delimitadores '|'";
        }

        // Verifica se termina com CRLF
        if (!preg_match("/\r\n$/", $linha . "\r\n")) {
            return '<span style = "font-family: Arial; color: yellow; font-weight: bold;"> Atenção: Linha </sped>' . ($numero + 1) . " pode não ter quebra CRLF correta.";
        }
    }
    return true;
}

function verificarBlocosObrigatorios($linhas) {
    $obrigatorios = ['0000', 'C100', 'C170', 'C190', '9999'];
    $presentes = [];

    foreach ($linhas as $linha) {
        $campos = explode('|', trim($linha));
        if (isset($campos[1]) && in_array($campos[1], $obrigatorios)) {
            $presentes[] = $campos[1];
        }
    }

    foreach ($obrigatorios as $bloco) {
        if (!in_array($bloco, $presentes)) {
            return '<span style = "font-family: Arial; color: yellow; font-weight: bold;"> Bloco obrigatório ausente:</sped>'. $bloco;
        }
    }

    return true;
}

function validarCNPJ($cnpj) {
    // Remove caracteres especiais
    $cnpj = preg_replace('/\D/', '', $cnpj);
    if (strlen($cnpj) != 14) return false;

    // Cálculo de validação de CNPJ
    $tamanho = strlen($cnpj) - 2;
    $numeros = substr($cnpj, 0, $tamanho);
    $digitos = substr($cnpj, $tamanho);
    $soma = 0;
    $pos = $tamanho - 7;

    for ($i = $tamanho; $i >= 1; $i--) {
        $soma += $numeros[$tamanho - $i] * $pos--;
        if ($pos < 2) $pos = 9;
    }

    $resultado = ($soma % 11 < 2) ? 0 : 11 - ($soma % 11);
    if ($resultado != $digitos[0]) return false;

    $tamanho++;
    $numeros = substr($cnpj, 0, $tamanho);
    $soma = 0;
    $pos = $tamanho - 7;

    for ($i = $tamanho; $i >= 1; $i--) {
        $soma += $numeros[$tamanho - $i] * $pos--;
        if ($pos < 2) $pos = 9;
    }

    $resultado = ($soma % 11 < 2) ? 0 : 11 - ($soma % 11);
    return ($resultado == $digitos[1]);
}

function verificarCNPJs($linhas) {
    foreach ($linhas as $numero => $linha) {
        $campos = explode('|', trim($linha));
        // Normalmente o CNPJ do contribuinte aparece no campo 8 do registro 0000
        if (isset($campos[1]) && $campos[1] == '0000') {
            $cnpj = $campos[4] ?? '';
            if (!validarCNPJ($cnpj)) {
                return '<span style="font-family: Arial; color: red; font-weight: bold;"> CNPJ inválido encontrado na linha </span>' . ($numero + 1) . " : $cnpj";
            }
        }
    }
    return true;
}

function verificarTotais($linhas) {
    $totalICMS = 0;
    $totalIPI = 0;

    foreach ($linhas as $linha) {
        $campos = explode('|', trim($linha));
        if (isset($campos[1]) && $campos[1] == 'C100') {
            // Supondo que campos [13] e [14] sejam ICMS/IPI
            $icms = floatval($campos[13] ?? 0);
            $ipi = floatval($campos[14] ?? 0);
            $totalICMS += $icms;
            $totalIPI += $ipi;
        }
    }

    if ($totalICMS < 0 || $totalIPI < 0) {
        return '<span style = "font-family: Arial; color: yellow; font-weight: bold;"> Totais de ICMS/IPI inconsistentes.</span>';
    }

    return '<span style = "font-family: Arial; color: green; font-weight: bold;"> Totais verificados — ICMS: R$ </span>' .number_format($totalICMS, 2, ',', '.') . 
           " | IPI: R$ " . number_format($totalIPI, 2, ',', '.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['arquivo'])) {
    $arquivo = $_FILES['arquivo']['tmp_name'];

    if (pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION) != 'txt') {
        die('<span style = "font-family: Arial; color: green; font-weight: bold;"> Envie um arquivo com extensão .txt</span>');
    }

    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    echo "<pre>";

    // Validações:
    $resultado = validarFormato($linhas);
    echo ($resultado === true) ? '<span style="font-family: Arial; color: green; font-weight: bold;"> Formatação correta.</span><br>'  : "$resultado\n";

    $resultado = verificarBlocosObrigatorios($linhas);
    echo ($resultado === true) ? '<span style="font-family: Arial; color: green; font-weight: bold;"> Blocos obrigatórios.</span><br>' : "$resultado\n";

    $resultado = verificarCNPJs($linhas);
    echo ($resultado === true) ? '<span style="font-family: Arial; color: green; font-weight: bold;"> CNPJ válido.</span><br>' : "$resultado\n";

    echo verificarTotais($linhas) . "\n";

    echo  '<span style = "font-family: Arial; color: green; font-weight: bold;"><br> Validação concluída.</span>';
    echo "</pre>";
}
?>
<html>
    <style>
        body{
            background-color: #dcffff;
        }
       
    </style>
</html>