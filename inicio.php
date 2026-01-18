<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="A new web page">
    <meta name="robots" content="index, follow">
    <link rel="icon" href="favicon.ico">
    <title>Document</title>
    <style>
    body {
      background-color: #000000;
      color: #ffffff;
      display: flex;
      flex-direction: column;
    }
    </style>
</head>
<body>
  <form method="post" action="siguiente.php">
        <h1 id="titulo">Bienvenido a la encuesta!!</h1>
        <h2 id="parrafo">Contesta las siguientes preguntas:</h2>
        
        <p id="pregunta"> Como te llamas??</p>
        <input id="nombre" type="text" placeholder="Nombre:">
        <button type="submit"> Continuar...</button>
        
    </form>
</body>
</html>