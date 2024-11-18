<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/styleperfilnutricionista.css')}}">
    <title>Perfilnutricionista</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div class="dashboard">
        <div class=contenido>
            <h1>Perfil Nutricionista</h1>
        </div>
        <div class="base">
            <button>Cerrar Sesion</button>
            <button>HOME</button>
        </div>

        <div class="botones">
            <button onclick="showform(1)">INFORMACION</button>
            <button onclick="showform(2)">CLIENTES</button>
        </div>
    </div>

    <div class="vistas">
        <div id="vistascontainer">
            <h1>INFORMACION</h1>
            <br>
                Nombre: {{$nombre}}<br>
                Correo: {{$correo}}<br>
                Telefono: {{$telefono}}<br>
                Sexo: {{$sexo}}<br>
                ID: {{$ID}}<br>
        </div>
    </div>

</body>

<script>
    function showform($num) {
        switch ($num) {
            case 1:
                info();
                break;

            case 2:
                verclientes();
                break;
            
            default:
                break;
        }
    }

    function info() {
        const container = document.getElementById("vistascontainer");
        let cuerpo = `<h1>INFORMACION</h1>
                <br>
                <h2>ID: {{ $ID }} </h2>
                <h2>NOMBRE: {{ $nombre }}</h2><br>
                <h2>CORREO: {{ $correo }}</h2><br>
                <h2>TELEFONO: {{ $telefono }}</h2><br>
                <h2>SEXO: {{ $sexo }}</h2><br> 
                <h2>ID: {{$ID}} </h2> <br>`;
        container.innerHTML = cuerpo;
    }

    function verclientes(){

    }
</script>

</html>