<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    link rel
</head>
<body>
<form action="insert.php" method="post" enctype="multipart/form-data">

      <select name="membro" required>
        <option>Selecione o Membro</option>
        <option>Kim Namjoon</option>
        <option>Kim Seokjin</option> 
        <option>Min Yoongi</option>
        <option>Jung Hoseok</option>
        <option>Park Jimin</option>
        <option>Kim Taehyung</option>
        <option>Jung JUngkook</option>
    </select><br><br>

    <label for="era">Era</label>
  <input type="text" name="era" required><br><br>

  <h5>Versão do photocard</h5>
  <input type="radio" name="versao" value="comum">Normal
   <input type="radio" name="versao" value="comum">Holografico
    <input type="radio" name="versao" value="comum">Transparent <br><br>
  


    <label for="Raridade">Raridade</label>
    <input type="text" name="raridade"><br><br>

           
    <label for="Oficial">Oficial: </label>
<input type="text" name="oficial"required><br><br>


    <label for="Preco">Preço:</label>
    <input type="text" name="preco" required><br><br>

    <label for="arquivo">Selecione uma imagem da capa:
    </label>
     <input type="file" name="arquivo" accept="image/*"  required><br><br>


     <button type="submit">Inserir Trading card</button>
</form>
</body>
</html>