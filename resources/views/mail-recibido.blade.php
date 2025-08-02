<!doctype html>
<html>
  <head>
    <meta name="viewport" content="width=device-width">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Mail</title>
  </head>
  <body>

    <h1>Has recibido un mensaje desde<br> la página web</h1>
    <br>
    <br>
    <h2 style="margin-top 30px;">Departe de:</h2>
    <p>{{$msg['name']}}</p>
    
    <h2>Correo:</h2>
    <p>{{$msg['email']}}</p>

    <h2>Asunto:</h2>
    <p>{{$msg['subject']}}</p>

    <h2>Mensaje:</h2>
    <p>{{$msg['message']}}</p>
    


  </body>
</html>