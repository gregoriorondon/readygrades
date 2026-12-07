<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes</title>
    <x-import />
    {{-- <link rel="stylesheet" href="/css/menu.css"> --}}
    @vite(['public/css/style.css'])
    <script>
        console.warn("Cuidado Usuario");
        console.warn("Si eres un usuario normal POR FAVOR NO USES ESTA CONSOLA")
        console.log("%c%s","color:red;background-color:yellow;font-size:25px;border-radius:10px;padding:0px 7px 0px 7px;","Cuidado!!!");
        console.log("%c%s","font-size: 18px;","No utilices esta consola, no escribas ni pegues ning\u00fan c\u00f3digo o script.");
    </script>
<body class="cuerpo">
    {{-- <x-menuuptt /> --}}
    <div>
        <x-authentication-card :$nucleos :$inscripcion />
    </div>
    <x-footer-original />
</body>
</html>
