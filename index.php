<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="index.php">
  <label for="name">Digite o nome:</label><br>
  <input type="text" id="fname" name="fname" value=""><br>
  <label for="name">Digite a sobrenome:</label><br>
  <input type="text" id="lname" name="lname" value=""><br><br>
  <input type="submit" value="Enviar">
</form>

</body>
<?php     
    $nome   = $_GET["fname"] ?? "nome";
    $sobre = $_GET["lname"] ?? "sobrenome";

    echo "Seu nome é $nome $sobre"
?>
</html>