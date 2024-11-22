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
            <button onclick="showform(2)">AÑADIR DISCIPLINA</button>
            <button onclick="showform(3)">EDITAR DISCIPLINA</button>
            <button onclick="showform(4)">ELIMINAR DISCIPLINA</button>
            <button onclick="showform(5)">VER DISCIPLINAS</button>
        </div>
    </div>

    <!-- hacer una opcion para que se vea por roles, por ejemplo solo los administrativos, solo clientes, etc
          o que se vea una opcion para buscar perfiles por nombre de usuario-->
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
    <!-- revisar comillas simples y dobles en los otros blade.php de admin -->
</body>

<script>
    function showform(number) {
        switch (number) {
            case 1:
                informacion();
                break;
            case 2:
                anadir();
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
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` <h1>INFORMACION</h1><br>
                                    Nombre: {{ $nombre }}<br>
                                    Correo: {{ $correo }}<br>
                                    Telefono: {{ $telefono }}<br>
                                    Sexo: {{ $sexo }}<br>
                                    ID: {{ $ID }}<br>`;
    }

    function anadir() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `   <h>AÑADIR DISCIPLINA</h1> <br>
                    <form id="formulario">

                        <p id="info">{{ $info }}</p> 
                        <label for="Nombre">Nombre:</label>
                        <input type="text" id="Nombre" name="Nombre" placeholder="Nombre" required>

                        <label for="Grupo">Grupo:</label>
                        <input type="text" id="Grupo" name="Grupo" placeholder="Grupo" required>

                        <label for="Horaini">Hora inicial:</label>
                        <input type="text" id="Horaini" name="Horaini" placeholder="Hora inicial" required>

                        <label for="Horafin">Hora final:</label>
                        <input type="text" id="Horafin" name="Horafin" placeholder="Hora final" required>

                        <label for="Sala">Sala:</label>
                        <input type="text" id="SalaID" name="Sala" placeholder="Sala" required>

                        <button type="button" onclick="enviar('Anadir')">AÑADIR</button> 

                    </form> `;
    }

    function editar() {
        const container = document.getElementById("vistascontainer");

        container.innerHTML = ` <h1>EDITAR DISCIPLINA</h1> <br>
                <form  id="formulario">
                    
        			<p id="info">{{ $info }}</p> 
                    <label for="ID">ID:</label>
                    <input type="text" id="ID" name="ID" placeholder="DisciplinaID" required>
                    <button type="button" onclick="enviar('EditarGet')">BUSCAR</button>
                
                </form>
                    `;
    }

    function eliminar() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` <h1>ELIMINAR DISCPLINA</h1>
                                <form  id=formulario>
                                    <p id='info'> {{ $info }} </p>

                                    <label for='ID'>ID:
                                        <input id='ID' name='ID' placeholder='DisciplinaID' required>
                                    </label>

                                    <button type='button' onclick="enviar('Eliminar')">ELIMINAR</button>
                                </form>`;
    }

    function ver() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` 
                            <div class="table-container">
                                <h2>LISTA DISCIPLINAS</h2>
                                
                                <table>
                                    <p id='info'>{{ $info }}</p>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Grupo</th>
                                            <th>Cupo</th>
                                            <th>SalaID</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodycontent">

                                    </tbody>
                                </table>
                          </div>
        `;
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
            case 'Anadir':
                data['Nombre'] = document.getElementById('Nombre').value;
                data['Grupo'] = document.getElementById('Grupo').value;
                data['Horaini'] = document.getElementById('Horaini').value;
                data['Horafin'] = document.getElementById('Horafin').value;
                data['SalaID'] = document.getElementById('SalaID').value;
                break;

            case 'Listar':
                break;

            case 'EditarGet':
                data['DisciID'] = document.getElementById('ID').value;
                break;

            case 'EditarPost':
                data['DisciID'] = document.getElementById('ID').value;
                data['Nombre'] = document.getElementById('Nombre').value;
                data['Grupo'] = document.getElementById('Grupo').value;
                data['Cupo'] = document.getElementById('Cupo').value;
                data['Horaini'] = document.getElementById('Horaini').value;
                data['Horafin'] = document.getElementById('Horafin').value;
                data['SalaID'] = document.getElementById('SalaID').value;
                break;

            case 'Eliminar':
                data['DisciID'] = document.getElementById('ID').value;
                break;
        }
        //console.log(data);
        $.ajax({
            url: '/perfiladmin/disciplinas',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(data),
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                //console.log(response);
                let datos = JSON.parse(response);

                switch (datos['Peticion']) {
                    case 'Listar':
                        listar(datos['Disciplinas']);
                        break;

                    case 'Anadir':
                        anadir();
                        infoparrafo = document.getElementById('info');
                        infoparrafo.innerText = datos['info'];
                        break;
                    case 'EditarGet':
                        if (datos['Disciplina']) {
                            editarget(datos['Disciplina']);
                        } else {
                            infoparrafo = document.getElementById('info');
                            infoparrafo.innerText = datos['info'];
                        }
                        break;

                    case 'EditarPost':
                        editar();
                        infoparrafo = document.getElementById('info');
                        infoparrafo.innerText = datos['info'];
                        break;

                    case 'Eliminar':
                        eliminar();
                        infoparrafo = document.getElementById('info');
                        infoparrafo.innerText = datos['info'];
                        break;
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error, xhr, status);
            }
        });
    }

    function editarget(disciplina) {
        const container = document.getElementById("vistascontainer");
        container.innerHTML = `
                <h1>EDITAR DISCIPLINA</h1> <br>
                <form action="/perfiladmin/disciplinas" method="post" id="formulario">
                    
        			<p id="info">{{ $info }}</p> 
                    <label for="ID">ID:</label>
                    <input type="text" id="ID" name="ID" placeholder="ID" value="${disciplina['ID']}" required readonly>

                    <label for="Nombre">Nombre:</label>
                    <input type="text" id="Nombre" name="Nombre" placeholder="Nombre" value="${disciplina['Nombre']}" required>
                    
                    <label for="Grupo">Grupo:</label>
                    <input type="text" id="Grupo" name="Grupo" placeholder="Grupo" value="${disciplina['Grupo']}" required>
                    
                    <label for="Cupo">Cupo:</label>
                    <input type="text" id="Cupo" name="Cupo" placeholder="Cupo" value="${disciplina['Cupo']}" required>

                    <label for="HoraIni">Hora inicial:</label>
                    <input type="text" id="HoraIni" name="HoraIni" placeholder="Cupo" value="${disciplina['Hora_Inicial']}" required>

                    <label for="HoraFin">Hora final:</label>
                    <input type="text" id="HoraFin" name="HoraFin" placeholder="Cupo" value="${disciplina['Hora_Final']}" required>
                    
                    <label for="SalaID">Sala:</label>
                    <input type="text" id="SalaID" name="SalaID" placeholder="Sala" value="${disciplina['SalaID']}" required>

                    <button type="button" onclick="enviar('EditarPost')">EDITAR</button> 
                
                </form>

        `;
    }

    function listar(disciplinas) {
        const container = document.getElementById('tbodycontent');
        cuerpo = '';
        if (Array.isArray(disciplinas)) {
            for (i = 0; i < disciplinas.length; i++) {
                disciplina = disciplinas[i];
                cuerpo += ` 
                    <tr>
                        <td>${disciplina['ID']}</td>
                        <td>${disciplina['Nombre']}</td>
                        <td>${disciplina['Grupo']}</td>
                        <td>${disciplina['Cupo']}</td>
                        <td>${disciplina['SalaID']}</td>
                    </tr>
                `;
            }
        }
        container.innerHTML = cuerpo;
    }
</script>

</html>
