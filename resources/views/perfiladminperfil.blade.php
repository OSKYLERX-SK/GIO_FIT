<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/styleperfiladmin.css')}}">
    <title>PerfilAdministrativo</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            <button onclick="showform(2)">REGISTRAR PERFIL</button>
            <button onclick="showform(3)">EDITAR PERFIL</button>
            <button onclick="showform(4)">ELIMINAR PERFIL</button>
            <button onclick="showform(5)">VER PERFIL</button>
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
                listar();
                break;
        }
    }

    function informacion(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` <h1>INFORMACION</h1><br>
                                    Nombre: {{$nombre}}<br>
                                    Correo: {{$correo}}<br>
                                    Telefono: {{$telefono}}<br>
                                    Sexo: {{$sexo}}<br>
                                    ID: {{$ID}}<br>`;
    }

    function registrar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `   <h1>REGISTRAR PERFIL</h1> <br>
                    <form action="/perfiladmin/perfil" method="post" id="formulario">

                        <p id="info">{{$info}}</p> 
                        <label for="ID">ID:</label>
                        <input type="text" id="ID" name="ID" placeholder="ID" required>

                        <button type="button" onclick="enviar('RegistrarGet')">BUSCAR</button> 

                    </form> `;
    }

    function editar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `   <h1>EDITAR PERFIL</h1> <br>
                    <form action="/perfiladmin/perfil" method="post" id="formulario">

                        <p id="info">{{$info}}</p> 
                        <label for="ID">ID:</label>
                        <input type="text" id="ID" name="ID" placeholder="ID" required>

                        <button type="button" onclick="enviar('EditarGet')">BUSCAR</button> 
                        
                    </form> `;
    }

    function eliminar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTMl = ` <h1>ELIMINAR PERFIL</h1>
                                <form method='post' action='perfiladmin/perfil' id=formulario>
                                    <p id='info'> {{$info}} </p>
                                    <label for='ID'>ID:
                                        <input id='ID' name='ID' placeholder='ID USUARIO' required>
                                    </label>

                                    <button type='button' onclick='enviar('EliminarGet')'>BUSCAR</button>
                                </form>`;
    }

    function listar(){
        const container = document.getElementById('vistascontainer');
        enviar('Listar');
    }

    function enviar(peticion){
        const container = document.getElementById(vistascontainer);
        let pinfo = document.getElementById('info');
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let datos = {
            'ID' : '{{$ID}}',
            'Peticion' : peticion,
            '_token' : token,
        }
        switch (peticion){
            case 'RegistrarGet':
                break;

            case 'RegistrarPost':
                break;

            case 'Listar':
                break;

            case 'EditarGet':
                break;

            case 'EditarPost':
                break;

            case 'EliminarGet':
                break;

            case 'EliminarPost':
                break;
        }
        $.ajax({
            url: 'perfiladmin/perfil',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(datos),
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            }, success: function (response){
                console.log(JSON.parse(response));
                let datos = JSON.parse(response);
                switch (datos['Peticion']){
                    case 'Listar':
                        listar(); 
                        break;

                    case '':
                        break;

                    default: 
                        container.reset();
                        pinfo.innerText = datos['info'];
                        break;
                }
            }, error: function(xhr, status, error){
                console.error('Error:', error);
            }
        });
    }

</script>

</html>