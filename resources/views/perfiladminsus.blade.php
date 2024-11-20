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
    function showform(number) {
        switch (number) {
            case 1:
                informacion();
                break;
            case 2:
                registrar();
                break;
            case 3:
                editar();
                break;
            case 4:
                eliminar();
                break;
            case 5:
                ver();
                break;
        }
    }

    function informacion(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>INFORMACION</h1>
            <br>
                Nombre: {{$nombre}}<br>
                Correo: {{$correo}}<br>
                Telefono: {{$telefono}}<br>
                Sexo: {{$sexo}}<br>
                ID: {{$ID}}<br>
        `;
    }

    function registrar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>REGISTRAR SUSCRIPCION</h1>
            <br>
            <p id='info'>{{$info}}</p>
            <form>
                <label for='Membresia'>Membresia:
                    <input type='text' name='Membresia' id='Membresia' placeholder='Membresia' required>
                </label>

                <label for='Plan'>Plan:
                    
                </label>

                <label for='Descripcion'>Membresia:
                    <input type='text' name='Membresia' id='Membresia' placeholder='Membresia' required>
                </label>
                  
                <label for='Precio'>Precio:
                    <input type='number' step='0.01' name='Precio' id='Precio' placeholder='Ejemplo: 321.50' required>
                </label>
            </form>
        `;
    }

    function editar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ``;
    }

    function eliminar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ``;
    }

    function ver(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ``;
    }


</script>

</html>