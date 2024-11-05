<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/styleperfiladmin.css')}}">
    <title>PerfilAdministrativo</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div class="dashboard">

        <div class=contenido>
            <h1>Perfil Administrativo</h1>
        </div>
        <div class="base">
            <button>Cerrar Sesion</button>
            <button>HOME</button>
        </div>

        <div class="botones">
            <button onclick="showform(1)">INFORMACION</button>
            <button onclick="showform(2)">REGISTRAR USUARIO</button>
            <button onclick="showform(3)">EDITAR USUARIO</button>
            <button onclick="showform(4)">ELIMINAR USUARIO</button>
            <button onclick="showform(5)">VER USUARIO</button>
        </div>
    </div>



    <div class="vistas">
        <div id="vistascontainer">
            <h1>INFORMACION</h1>
            <brr>
                <h2>Nombre: {{$nombre}}</h2><br>
                <h2>Correo: {{$correo}}</h2><br>
                <h2>Telefono: {{$telefono}}</h2><br>
                <h2>Sexo: {{$sexo}}</h2><br>
                <h2>ID: {{$ID}}</h2><br>
        </div>
    </div>


</body>

<script>
    function showform(number) {
        const formcontainer = document.getElementById('vistascontainer');
        formbody = '';
        switch (number) {
            case 1:
                formbody = informacion();
                break;
            case 2:
                formbody = registrar();
                break;
            case 3:
                formbody = editar();
                break;
            case 4:
                formbody = eliminar();
                break;
            case 5:
                formbody = ver();
                break;
        }
        formcontainer.innerHTML = formbody;
    }
</script>

</html>