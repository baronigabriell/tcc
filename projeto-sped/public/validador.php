<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Validador SPED Fiscal</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; padding: 40px; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 600px; margin: auto; box-shadow: 0 0 10px #ccc; }
        input[type="file"] { margin-top: 15px; }
        button { margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        pre { background: #eee; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Validador de Arquivo SPED Fiscal</h2>
    <form action="validador_sped.php" method="POST" enctype="multipart/form-data">
        <label>Selecione o arquivo SPED (.txt):</label><br>
        <input type="file" name="arquivo" accept=".txt" required><br>
        <button type="submit">Validar</button>
    </form>
</div>
</body>
<style>
    body{
        background-color: #dcffff;
    }
</style>
</html>
