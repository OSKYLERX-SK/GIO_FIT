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
            <button onclick="showform(2)">REGISTRAR SALA</button>
            <button onclick="showform(3)">EDITAR SALA</button>
            <button onclick="showform(4)">ELIMINAR SALA</button>
            <button onclick="showform(5)">VER SALAS</button>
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
            <h1>REGISTRAR SALA</h1>
            <br>
                <form id='formulario'>
                    <p id='info'>{{$info}}</p>
                    <label for='Nombre'>Nombre:
                        <input type='text' name='Nombre' id='Nombre' placeholder='Nombre Sala' required>
                    </label>

                    <label for='Capacidad'>Capacidad:
                        <input type='text' name='Capacidad' id='Capacidad' placeholder='Capacidad de la Sala' required>
                    </label>

                    <button type='button' onclick='enviar("Registrar")'>REGISTRAR</button>
                </form>
            `;
    }

    function editar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>EDITAR PROMOCION</h1>
            <br>
                <form id='formulario'>
                    <p id='info'>{{$info}}</p>
                    <label for='ID'>ID:
                        <input type='number' name='ID' id='ID' placeholder='ID' required>
                    </label>

                    <button type='button' onclick='enviar("EditarGet")'>EDITAR</button>
                </form>
            `;
    }

    function eliminar(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>ELIMINAR PROMOCION</h1>
            <br>
                <form id='formulario'>
                    <p id='info'>{{$info}}</p>
                    <label for='ID'>ID:
                        <input type='number' name='ID' id='ID' placeholder='ID' required>
                    </label>

                    <button type='button' onclick='enviar("Eliminar")'>ELIMINAR</button>
                </form>
            `;
    }

    function ver(){
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `<div class="table-container">
                            <h2>LISTA PROMOCIONES</h2>
                            <table>
                                <p id="info">{{$info}}</p>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Capacidad</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodycontent">

                                </tbody>
                            </table>
                          </div>`;
        enviar('Listar');
    }

    function enviar(peticion){
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
		
        let data = {
			'_token': token,
			'ID': '{{$ID}}',
			'Peticion': peticion,
		};

        switch (peticion){
            case 'Registrar':
                data['Nombre'] = document.getElementById('Nombre').value;
                data['Capacidad'] = document.getElementById('Capacidad').value;
                break;

            case 'EditarGet': 
                data['SalaID'] = document.getElementById('ID').value;
                break;

            case 'EditarPost':
                data['SalaID'] = document.getElementById('ID').value;
                data['Nombre'] = document.getElementById('Nombre').value;
                data['Capacidad'] = document.getElementById('Capacidad').value;
                break; 

            case 'Eliminar': 
                data['SalaID'] = document.getElementById('ID').value;
                break; 

            case 'Listar': 
                break;
        }
        $.ajax({
            url: '/perfiladmin/sala',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(data),
            headers: {
            'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function (response) {
                //Si todo ok, esta funcion se ejecuta y aqui se obtiene la respuesta del servidor
                datos = JSON.parse(response);
                console.log('Exito', datos);

                switch (datos['Peticion']){
                    case 'Registrar':
                        pinfo = document.getElementById('info');
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'EditarGet': 
                        if (datos['Sala']){
                            get(datos['Sala']);
                        }else{
                            pinfo = document.getElementById('info');
                            let pinfo = datos['info'];
                        }
                        break;

                    case 'EditarPost':
                        editar();
                        pinfo = document.getElementById('info');
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'Eliminar':
                        eliminar();
                        pinfo = document.getElementById('info');
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'Listar': 
                        if (Array.isArray(datos['Salas'])){
                            listar(datos['Salas']);
                        }else{
                            pinfo = document.getElementById('info');
                            pinfo.innerHTML = datos['info'];
                        }
                        break;
                }
            },
            error: function (jqXHR, textStatus, error){
                //Si algo falla, esta funcion se ejecuta y se obtiene el error 
                console.error('Error:', error);
            },
        });

    }

    function get(sala){
        let container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>EDITAR PROMOCION</h1>
            <br>
            <form id='formulario'>
                    <p id='info'>{{$info}}</p>
                    <label for='ID'>ID:
                        <input type='text' name='ID' id='ID' value="${sala['ID']}" required readonly>
                    </label>

                    <label for='Nombre'>Nombre:
                        <input type='text' name='Nombre' id='Nombre' placeholder='Nombre Sala' value="${sala['Descripcion']}" required>
                    </label>

                    <label for='Capacidad'>Nombre:
                        <input type='text' name='Capacidad' id='Capacidad' placeholder='Capacidad Sala' value="${sala['Capacidad']}" required>
                    </label>

                    <button type='button' onclick='enviar("EditarPost")'>EDITAR</button>
            </form>
        `;
    }

    function listar(salas){
        let container = document.getElementById('tbodycontent');
        let cuerpo = '';
        for (let i=0; i<salas.length; i++){
            let sala = salas[i];
            cuerpo+=`
                <tr>
                    <td>${sala['ID']}</td>
                    <td>${sala['Descripcion']}</td>
                    <td>${sala['Capacidad']}</td>
                </tr>
            `;
        }
        container.innerHTML = cuerpo;
    }

</script>

</html>