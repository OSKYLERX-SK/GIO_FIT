<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/styleperfiladmin.css') }}">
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
            <button onclick="showform(2)">REGISTRAR USUARIO</button>
            <button onclick="showform(3)">EDITAR USUARIO</button>
            <button onclick="showform(4)">ELIMINAR USUARIO</button>
            <button onclick="showform(5)">VER USUARIOS</button>
        </div>
    </div>



    <div class="vistas">
        <div id="vistascontainer">
            <h1>INFORMACION</h1>
            <br>
            Nombre: {{ $nombre }}<br>
            Correo: {{ $correo }}<br>
            Telefono: {{ $telefono }}<br>
            Sexo: {{ $sexo }}<br>
            ID: {{ $ID }}<br>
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

    function informacion() {
        const container = document.getElementById("vistascontainer");
        container.innerHTML = ` <h1>INFORMACION</h1><br>
                                Nombre: {{ $nombre }}<br> 
                                Correo: {{ $correo }}<br> 
                                Telefono: {{ $telefono }}<br>
                                Sexo: {{ $sexo }}<br>
                                ID: {{ $ID }} `;
    }

    function registrar() {
        const container = document.getElementById("vistascontainer");
        container.innerHTML = `  <h1>REGISTRAR USUARIO</h1> <br>
                    <form action="/perfiladmin/usuario" method="post" id="formulario">
                    
                    <p id="info">{{ $info }}</p> 
                    <label for="ID">ID:</label>
                    <input type="text" id="ID" name="ID" placeholder="CI" required>

                    <label for="Nombre">Nombre:</label>
                    <input type="text" id="Nombre" name="Nombre" placeholder="Nombre" required>
                    
                    <label for="Correo">Correo Electrónico:</label>
                    <input type="email" id="Correo" name="Correo" placeholder="ejemplo@dominio" required>
                    
                    <label for="Telefono">Telefono:</label>
                    <input type="tel" id="Telefono" name="Telefono" placeholder="Ejm. 71234567" required>
                    
                    <label for="Contrasena">Contraseña:</label>
                    <input type="password" id="Contrasena" name="Contrasena" placeholder="Contrasena" required>
                    
                    <label for="Fecha_nacimiento">Fecha de Nacimiento:</label>
                    <input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" required>
                    
                    <label> Roles: </label>
                    <div class="checkboxes">
                        <label><input type="checkbox" name="Roles[]" value="C"> Cliente </label>
                        <label><input type="checkbox" name="Roles[]" value="A"> Administrativo </label>
                        <label><input type="checkbox" name="Roles[]" value="I"> Instructor </label>
                        <label><input type="checkbox" name="Roles[]" value="N"> Nutricionista </label>
                    </div>

                    <label>Sexo:</label>
                    <div class="radio">
                        <label>
                            <input type="radio" name="Sexo" value="M">Masculino
                        </label>
                        <label>
                            <input type="radio" name="Sexo" value="F">Femenino
                        </label>
                    </div>

                    <button type="button" onclick="enviar('Registrar')">REGISTRAR</button> 
                    </form>`;
    }

    function editar() {
        const container = document.getElementById("vistascontainer");

        container.innerHTML = ` <h1>EDITAR USUARIO</h1> <br>
                <form action="/perfiladmin/usuario" method="post" id="formulario">
                    
        			<p id="info">{{ $info }}</p> 
                    <label for="ID">ID:</label>
                    <input type="text" id="ID" name="ID" placeholder="CI" required>
                    <button type="button" onclick="enviar('EditarGet')" id="editarget">BUSCAR</button>
                
                </form>
                    `; //U de Update
    }

    function eliminar() {
        const container = document.getElementById("vistascontainer");
        container.innerHTML = ` <h1>ELIMINAR USUARIO</h1>
                                <form action="/perfiladmin/usuario" method="post" id="formulario">
                                    <p id="info"> {{ $info }} </p>
                                    <label for="ID">Usuario a eliminar: </label>
                                    <input type="text" id="ID" name="ID" placeholder="CI">
                                    <button type="button" onclick="enviar('Eliminar')" >ELIMINAR</button>
                                </form>
                                 `; //D de Delete
    }

    function ver() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `<div class="table-container">
                            <h2>LISTA USUARIOS</h2>
                            <p id="info">{{ $info }}</p>
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>CI</th>
                                        <th>Nombre</th>
                                        <th>Correo</th>
                                        <th>Telefono</th>
                                        <th>Sexo</th>
                                        <th>FechaNacimiento</th>
                                        <th>RolA</th>
                                        <th>RolC</th>
                                        <th>RolI</th>
                                        <th>RolN</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodycontent">

                                </tbody>
                            </table>
                          </div>`;
        enviar('Listar');
    }

    function enviar(peticion) {
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let data = {
            '_token': token,
            'ID': '{{ $ID }}',
            'Peticion': peticion,
        };
        switch (peticion) {
            case 'Registrar':
                data['ClienteID'] = document.getElementById('ID').value;
                data['Nombre'] = document.getElementById('Nombre').value;
                data['Telefono'] = document.getElementById('Telefono').value;
                data['Correo'] = document.getElementById('Correo').value;
                data['Fecha_nacimiento'] = document.getElementById('Fecha_nacimiento').value;
                data['Contrasena'] = document.getElementById('Contrasena').value;
                data['Sexo'] = document.querySelector('input[name="Sexo"]:checked')?.value;

                const Seleccionados = document.querySelectorAll('input[name="Roles[]"]:checked');
                const rolesSeleccionados = [];
                Seleccionados.forEach(function(checkbox) {
                    rolesSeleccionados.push(checkbox.value);
                });
                data['Roles'] = rolesSeleccionados;
                break;

            case 'EditarPost':
                data['ClienteID'] = document.getElementById('ID').value;
                data['Nombre'] = document.getElementById('Nombre').value;
                data['Telefono'] = document.getElementById('Telefono').value;
                data['Correo'] = document.getElementById('Correo').value;
                data['Fecha_nacimiento'] = document.getElementById('Fecha_nacimiento').value;
                data['Sexo'] = document.querySelector('input[name="Sexo"]:checked')?.value;
                break;

            case 'EditarGet':
                data['ClienteID'] = document.getElementById('ID').value;
                break;

            case 'Eliminar':
                data['Cliente   ID'] = document.getElementById('ID').value;
                break;

            case 'Listar':
                break
        }
        $.ajax({
            url: '/perfiladmin/usuario',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(data),
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                let recibido = JSON.parse(response);
                console.log('Éxito:', recibido);
                switch (recibido['Peticion']) {
                    case 'Listar':
                        listarusuario(recibido['usuarios']);
                        break;

                    case 'EditarGet':
                        if (recibido['usuario']) {
                            editarget(recibido['usuario']);
                        } else {
                            let infoparrafo = document.getElementById('info');
                            infoparrafo.innerText = recibido['info'];
                        }
                        break;

                    default:
                        let formulario = document.getElementById('formulario');
                        let infoparrafo = document.getElementById('info');
                        infoparrafo.innerText = recibido['info'];
                        formulario.reset();
                        break;
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    function listarusuario(datos) {
        const container = document.getElementById('tbodycontent');
        cuerpo = '';
        console.log(datos);
        if (Array.isArray(datos)) {
            for (let i = 0; i < datos.length; i++) {
                let usuario = datos[i];
                cuerpo += `
                    <tr>
                        <td>${usuario['ID']}</td>
                        <td>${usuario['CI']}</td>
                        <td>${usuario['Nombre']}</td>
                        <td>${usuario['Correo']}</td>
                        <td>${usuario['Telefono']}</td>
                        <td>${usuario['Sexo']}</td>
                        <td>${usuario['Fecha_Nacimiento']}</td>
                        <td>${usuario['RolA']}</td>
                        <td>${usuario['RolC']}</td>
                        <td>${usuario['RolI']}</td>
                        <td>${usuario['RolN']}</td>
                    </tr>               
                `;
            }
        }
        container.innerHTML = cuerpo;
    }

    function editarget(usuario) {
        const container = document.getElementById("vistascontainer");
        container.innerHTML = `
                <h1>EDITAR USUARIO</h1> <br>
                <form action="/perfiladmin/usuario" method="post" id="formulario">
                    
        			<p id="info">{{ $info }}</p> 
                    <label for="ID">ID:</label>
                    <input type="text" id="ID" name="ID" placeholder="CI" value="${usuario['CI']}" required readonly>

                    <label for="Nombre">Nombre:</label>
                    <input type="text" id="Nombre" name="Nombre" placeholder="Nombre" value="${usuario['Nombre']}" required>
                    
                    <label for="Correo">Correo Electrónico:</label>
                    <input type="email" id="Correo" name="Correo" placeholder="ejemplo@dominio" value="${usuario['Correo']}" required>
                    
                    <label for="Telefono">Telefono:</label>
                    <input type="tel" id="Telefono" name="Telefono" placeholder="Ejm. 71234567" value="${usuario['Telefono']}" required>
                    
                    <label for="Fecha_nacimiento">Fecha de Nacimiento:</label>
                    <input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="${usuario['Fecha_Nacimiento']}" required>

                    <label for="Sexo">Sexo:</label>
                    <div class="radio">
                        <label>
                            <input type="radio" name="Sexo" value="M">Masculino
                        </label>
                        <label>
                            <input type="radio" name="Sexo" value="F">Femenino
                        </label>
                    </div>

                    <button type="button" onclick="enviar('EditarPost')">EDITAR</button> 
                
                </form>

        `;
        let checkboxes = document.getElementsByName('Sexo');
        checkboxes.forEach(checkbox => checkbox.checked = false);
        if (usuario['Sexo'] == 'M') {
            checkboxes[0].checked = true;
        } else {
            checkboxes[1].checked = true;
        }
    }
</script>


</html>
