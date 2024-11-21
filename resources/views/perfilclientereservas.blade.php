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
            <h1>Perfil Cliente</h1>
        </div>
        <div class="base">
            <button>Cerrar Sesion</button>
            <button>HOME</button>
        </div>

        <div class="botones">
            <button onclick="showform(1)">INFORMACION</button>
            <button onclick="showform(2)">AÑADIR RESERVA</button>
            <button onclick="showform(3)">VER RESERVAS</button>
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
    <!-- revisar comillas simples y dobles en los otros blade.php de admin -->
</body>

<script>
    function showform(number) {
        switch (number) {
            case 1:
                informacion();
                break;
            case 2:
                anadirreserva();
                break;
            case 3:
                verreservas();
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

    function anadirreserva() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `   <h>AÑADIR RESERVA</h1> <br>
                    <form id="formulario">
                        <p id="info">{{ $info }}</p> 
                        <label for="Nombre">Nombre:</label>
                        <input type="text" id="Nombre" name="Nombre" placeholder="Nombre" required>
                        <label for="Grupo">Grupo:</label>
                        <input type="text" id="Grupo" name="Grupo" placeholder="Grupo" required>
                        <label for="Sala">Sala:</label>
                        <input type="text" id="SalaID" name="Sala" placeholder="Sala" required>
                        <button type="button" onclick="enviar('AnadirGet')">AÑADIR</button> 
                    </form> `;
    }

    function verreservas() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` 
                            <div class="table-container">
                                <h2>LISTA DE RESERVAS</h2>
                                
                                <table>
                                    <p id='info'>{{ $info }}</p>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Fecha</th>
                                            <th>Estado</th>
                                            <th>Disciplina</th>
                                            <th>Grupo</th>
                                            <th>Cupo</th>
                                            <th>Hora de inicio</th>
                                            <th>Hora final</th>
                                            <th>CANCELAR</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodycontent">

                                    </tbody>
                                </table>
                          </div>
        `;
        enviar('ListarGet');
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
                data['SalaID'] = document.getElementById('SalaID').value;
                break;

            case 'ListarGet':
                break;
            
            case 'Cancelar':
                data['botonid'] = document.getElementById('botonid').value;
                break;
        }
        console.log(data);
        $.ajax({
            url: '/perfilcliente/reservas',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(data),
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                console.log(response);
                let datos = JSON.parse(response);

                switch (datos['Peticion']) {
                    case 'ListarGet':
                        listarget(datos['Reservas'],datos['Disciplinas']);
                        break;

                    case 'Cancelar':
                        verreservas();
                        break;
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error, xhr, status);
            }
        });
    }

    function listarget(reservas,disciplinas) {
        const container = document.getElementById('tbodycontent');
        cuerpo = '';
        if (Array.isArray(reservas)) {
            for (i = 0; i < reservas.length; i++) {
                reserva = reservas[i];
                for(i = 0; i < disciplinas.length; i++){
                    disciplina = disciplinas[i];
                    if(reserva['DisciplinaID']==disciplina['ID']){
                        disci = disciplina;
                    }
                }
                cuerpo += ` 
                    <tr>
                        <td>${reserva['ID']}</td>
                        <td>${reserva['Fecha']}</td>
                        <td>${reserva['Estado']}</td>
                        <td>${disci['Nombre']}</td>
                        <td>${disci['Grupo']}</td>
                        <td>${disci['Cupo']}</td>
                        <td>${disci['Hora_Inicial']}</td>
                        <td>${disci['Hora_Final']}</td>
                        <td><button id='botonid' value="${reserva['ID']}" onclick="enviar('Cancelar')">Cancelar</button></td>
                    </tr>
                `;
            }
        }
        container.innerHTML = cuerpo;
    }
</script>

</html>
