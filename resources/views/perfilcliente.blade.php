<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil Cliente</title>
    <link rel="stylesheet" href="{{ asset('css/styleperfilcliente.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="dashboard">

        <h1>Perfil Cliente</h1>
        <div class="base">
            <button>Cerrar Sesion</button>
            <button>HOME</button>
        </div>

        <div class="botones">
            <button onclick="showform(1)">INFORMACION</button>
            <button onclick="showform(2)">HISTORIAL DE PAGOS</button>
            <button onclick="showform(3)">COMPROBANTE</button>
            <!--<button onclick="showform(4)">SEGUIMIENTO</button>-->
            <button onclick="showform(5)">ANTECEDENTES</button>
        </div>
    </div>

    <!-- Contenido principal -->
    <div class="vistas">
        <div id="vistascontainer">
            <h1>INFORMACION</h1>
            <br>
            <h2>NOMBRE: {{ $nombre }}</h2><br>
            <h2>CORREO: {{ $correo }}</h2><br>
            <h2>TELEFONO: {{ $telefono }}</h2><br>
            <h2>SEXO: {{ $sexo }}</h2><br>
            <h2>ID: {{ $ID }}</h2><br>
        </div>
    </div>
</body>

<script>
    function showform($num) {
        $ID = {{$ID}};
        switch ($num) {
            case 1:
                info();
                break;

            case 2:
                pagocliente($ID);
                break;

            case 3:
                comprobantecliente($ID);
                break;

            case 4:
                seguimiento();
                break;

            case 5:
                antecedentecliente($ID);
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

    function pagocliente($ID) {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const data = {
            Peticion: "P",
            ID: $ID ,
            _token: token,
        };
        console.log(data);

        $.ajax({
            url: '/perfilcliente', // Cambia esto por la URL a la que deseas enviar los datos
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data), // Convierte el objeto a JSON
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                tbody = ''; // Inicializar tbody
                console.log(data);
                if (Array.isArray(JSON.parse(response))){
                    dato = JSON.parse(response);
                    for (let i = 0; i < dato.length; i++) {
                        pago = dato[i];
                        tbody += `<tr>
                                    <td>${pago.Fecha}</td>
                                    <td>${pago.SuscripcionID}</td>
                                    <td>${pago.PromocionesID}</td>
                                    <td>${pago.Monto_total}</td>
                                    <td>${pago.Metodo_de_pago}</td>
                                </tr>`;
                    }
                }
                cuerpo = `<div class="container-pago">
                            <h2>Lista de Pagos</h2>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Suscripcion</th>
                                        <th>Promoción</th>
                                        <th>Monto Total</th>
                                        <th>Metodo de Pago</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${tbody}
                                </tbody>
                            </table>
                          </div>`;

                const container = document.getElementById("vistascontainer");
                container.innerHTML = cuerpo;
                // Agregar el contenido generado al tbody de la tabla
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    function comprobantecliente($ID) {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const data = {
            Peticion: "C",
            ID: $ID,
            _token: token,
        };
        console.log(data);

        $.ajax({
            url: '/perfilcliente', // Cambia esto por la URL a la que deseas enviar los datos
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data), // Convierte el objeto a JSON
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                tbody = ''; // Inicializar tbody
                console.log(response);
                if (Array.isArray(JSON.parse(response))){
                    dato = JSON.parse(response);
                    for (let i = 0; i < dato.length; i++) {
                        comprobante = dato[i];
                        tbody += `<tr>
                                    <td>${comprobante.Monto}</td>
                                    <td>${comprobante.Fecha_ini_mem}</td>
                                    <td>${comprobante.Fecha_fin_mem}</td>
                                </tr>`;
                    }
                }
                cuerpo = `<div class="container-comprobante">
                <h2>Lista de Pagos</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Monto</th>
                                    <th>Fecha de inicio</th>
                                    <th>Fecha de finalizacion</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${tbody}
                            </tbody>
                        </table></div>`;

                const container = document.getElementById("vistascontainer");
                container.innerHTML = cuerpo;
                // Agregar el contenido generado al tbody de la tabla
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    function seguimiento() {
        cuerpo = ` <div class="seguimiento-box">
            <div class="info">
                <p><strong>Fecha:</strong> 2024-10-20</p>
                <p><strong>Observaciones:</strong> Buen progreso</p>
                <p><strong>Objetivo:</strong> Mejorar resistencia</p>
                <p><strong>Rutina asignada:</strong> Cardio y fuerza</p>
                <p><strong>Fecha prox seg:</strong> 2024-11-01</p>
            </div>
        </div>`;
        const container = document.getElementById("vistascontainer");
        container.innerHTML = cuerpo;
    }

    function antecedentecliente($ID) {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const data = {
            Peticion: "A",
            ID: $ID,
            _token: token,
        };
        console.log(data);

        $.ajax({
            url: '/perfilcliente', // Cambia esto por la URL a la que deseas enviar los datos
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data), // Convierte el objeto a JSON
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                tbody = ''; // Inicializar tbody
                console.log(data);
                if (Array.isArray(JSON.parse(response))){
                    dato = JSON.parse(response);
                    for (let i = 0; i < dato.length; i++) {
                        antecedente = dato[i];
                        tbody += `<p><strong>Fecha:</strong> ${antecedente.Fecha}</p>
                                        <p><strong>Peso:</strong> ${antecedente.Peso}</p>
                                        <p><strong>Altura:</strong> ${antecedente.Altura}</p>
                                        <p><strong>IMC:</strong> ${antecedente.IMC}</p>
                                        <p><strong>GC:</strong> ${antecedente.GC}</p>
                                        <p><strong>MM:</strong> ${antecedente.MM}</p>
                                        <p><strong>Diagnostico:</strong> ${antecedente.Diagnostico}</p>
                                        <p><strong>Recomendaciones:</strong> ${antecedente.Recomendaciones}</p>
                                        <p><strong>Objetivo:</strong> ${antecedente.Objetivo}</p>
                                        <p><strong>Fecha de la proxima consulta:</strong> ${antecedente.Fecha_Prox_Consulta}</p>`;
                    }
                }
                cuerpo = `<div class="container-antecedente">
                            <h2>Antecedentes</h2>
                            <div class="antecedente-box">
                                <div class="info-antecedente">
                                    ${tbody}
                                </div>
                            </div>
                        </div>`;

                const container = document.getElementById("vistascontainer");
                container.innerHTML = cuerpo;
                // Agregar el contenido generado al tbody de la tabla
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    function datos(data, token) {
        $.ajax({
            url: '/perfilcliente', // Cambia esto por la URL a la que deseas enviar los datos
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data), // Convierte el objeto a JSON
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                console.log('Éxito:', response);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }
</script>

</html>
