<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil Cliente</title>
    <link rel="stylesheet" href="{{ asset('css/styleperfiladmin.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://js.stripe.com/v3/"></script>

</head>

<body>
    <form id='payment-form'><div id='card-element'></div><button type='submit'>PAGAR</button></form>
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
            <form action="/perfilcliente" method="POST">
                @csrf
                <input type="hidden" name="ID" value="{{ $ID }}">
                <button type="submit" name="Peticion" value="ClienteReserva">RESERVAR</button>
            </form>
        </div>
    </div>

    <!-- Contenido principal -->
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
    var stripe = Stripe('env("STRIPE_KEY")'); // Tu clave pública de Stripe
    var elements = stripe.elements();
    var card = elements.create('card'); // Creamos el elemento de tarjeta

    // Montamos el elemento en el DOM
    card.mount('#card-element');

    // Manejar el envío del formulario
    function prepararPago() {
        $('#payment-form').on('submit', function(event) {
            event.preventDefault();

            stripe.createToken(card).then(function(result) {
                if (result.error) {
                    // Muestra el error si lo hay
                    $('#error-message').text(result.error.message);
                } else {
                    // Enviar el token a tu servidor para completar el pago
                    var token = result.token.id;
                    makePayment(token);
                }
            });
        });
    }

    // Función para hacer el pago con AJAX
    function makePayment(token) {
        $.ajax({
            url: '/perfilcliente', // La ruta que procesará el pago
            type: 'POST',
            data: {
                token: token,
                _token: '{{ csrf_token() }}', // CSRF token para Laravel
                ID: '{{$ID}}',
                Peticion: 'Pagar',
                PagoID: document.getElementById('PagoID').value,
            },
            success: function(response) {
                if (response.info === 'Pago exitoso') {
                    alert('Pago realizado con éxito');
                } else {
                    alert('Hubo un problema con el pago');
                }
            }
        });
    }

    function showform($num) {
        switch ($num) {
            case 1:
                info();
                break;

            case 2:
                pagocliente();
                break;

            case 3:
                comprobantecliente();
                break;

            case 4:
                seguimiento();
                break;

            case 5:
                antecedentecliente();
                break;

            default:
                break;
        }
    }

    function info() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` <h1>INFORMACION</h1><br>
            <br>
                <form id='formulario'>
                    <p id='info'>{{$info}}</p>
                    <label for='ID'>ID:
                        <input type='text' name='ID' id='ID' placeholder='ID' value="{{$ID}}" required readonly>
                    </label>

                     <label for='Nombre'>Nombre:
                        <input type='text' name='Nombre' id='Nombre' placeholder='Nombre' value="{{$nombre}}" required>
                    </label>

                     <label for='Telefono'>Telefono:
                        <input type='text' name='Telefono' id='Telefono' placeholder='Telefono' value="{{$telefono}}" required>
                    </label>

                     <label for='Correo'>Correo:
                        <input type='email' name='Correo' id='Correo' placeholder='Correo' value="{{$correo}}" required>
                    </label>

                     <label for='Sexo'>Sexo:
                        <input type='Text' name='Sexo' id='Sexo' placeholder='Sexo' value="{{$sexo}}" required>
                    </label>

                    <label for='Fecha'>Fecha:
                        <input type='date' name='Fecha' id='Fecha' placeholder='Fecha' value="{{$fecha}}" required>
                    </label>

                    <label for='Contrasena'>Contraseña:
                        <input type='text' name='Contrasena' id='Contrasena' placeholder='Contrasena' value="{{$contrasena}}" required>
                    </label>
                    
                    <input type="hidden" id="perfilid" value={{$perfilid}}>

                    <button type='button' onclick='enviar("InfoPost")'>EDITAR</button>
                </form>`;
    }

    function pagocliente() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` 
                            <div class="table-container">
                                <h2>LISTA DE PAGOS</h2>
                                
                                <table>
                                    <p id='info'>{{ $info }}</p>
                                    <thead>
                                        <tr>
                                        <th>ID</th>
                                        <th>Fecha</th>
                                        <th>Suscripcion</th>
                                        <th>Promoción</th>
                                        <th>Monto Total</th>
                                        <th>Metodo de Pago</th>
                                        <th>Pagar</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodycontent">

                                    </tbody>
                                </table>
                          </div>
        `;
        enviar('ListarPagos');
    }

    function comprobantecliente() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` 
                            <div class="table-container">
                                <h2>LISTA DE COMPROBANTES</h2>
                                
                                <table>
                                    <p id='info'>{{ $info }}</p>
                                    <thead>
                                        <tr>
                                        <th>ID</th>
                                        <th>Monto</th>
                                        <th>Fecha de inicio</th>
                                        <th>Fecha de finalizacion</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodycontent">

                                    </tbody>
                                </table>
                          </div>
        `;
        enviar('ListarComprobantes');
    }

    function antecedentecliente() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = ` 
                            <div class="table-container">
                                <h2>LISTA DE COMPROBANTES</h2>
                                
                                <table>
                                    <p id='info'>{{ $info }}</p>
                                    <thead>
                                        <tr>
                                        <th>ID</th>
                                        <th>Fecha</th>
                                        <th>Diagnostico</th>
                                        <th>Recomendaciones</th>
                                        <th>Objetivo</th>
                                        <th>Peso</th>
                                        <th>Altura</th>
                                        <th>IMC</th>
                                        <th>Fecha de prox consulta</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodycontent">

                                    </tbody>
                                </table>
                          </div>
        `;
        enviar('ListarAntecedentes');
    }

    function enviar(peticion) {
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let data = {
            '_token': token,
            'ID': '{{ $ID }}',
            'Peticion': peticion,
        };

        switch (peticion) {
            case 'InfoPost':
                data['ClienteID'] = document.getElementById('ID').value;
                data['Nombre'] = document.getElementById('Nombre').value;
                data['Correo'] = document.getElementById('Correo').value;
                data['Telefono'] = document.getElementById('Telefono').value;
                data['Sexo'] = document.getElementById('Sexo').value;
                data['Fecha'] = document.getElementById('Fecha').value;
                data['Contrasena'] = document.getElementById('Contrasena').value;
                data['PerfilID'] = document.getElementById('perfilid').value;
                break;
            case 'ListarPagos':
                break;

            case 'ListarComprobantes':
                break;

            case 'ListarAntecedentes':
                break;
        }
        $.ajax({
            url: '/perfilcliente', // Cambia esto por la URL a la que deseas enviar los datos
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data), // Convierte el objeto a JSON
            headers: {
                'X-CSRF-TOKEN': token // Incluir el token CSRF en los encabezados
            },
            success: function(response) {
                let datos = JSON.parse(response);

                switch (datos['Peticion']) {
                    case 'ListarPagos':
                        listarpagos(datos['Pagos']);
                        break;

                    case 'ListarComprobantes':
                        listarcomprobantes(datos['Comprobantes']);
                        break;

                    case 'ListarAntecedentes':
                        listarantecedentes(datos['Antecedentes']);
                        break;

                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error, xhr, status);
            }
        });
    }

    function listarpagos(pagos) {
        const container = document.getElementById('tbodycontent');
        cuerpo = '';
        if (Array.isArray(pagos)) {
            for (i = 0; i < pagos.length; i++) {
                pago = pagos[i];
                if (pago['Metodo_de_pago'] == "T") {
                    metodo = "Tarjeta";
                    botonpagar = `<button type='button' onclick="boton(${pago['ID']})">PAGAR</button>`;
                } else if (pago['Metodo_de_pago'] == "E") {
                    metodo = "Efectivo";
                    botonpagar = ' ';
                }
                cuerpo += ` 
                    <tr>
                        <td>${pago['ID']}</td>
                        <td>${pago['Fecha']}</td>
                        <td>${pago['SuscripcionID']}</td>
                        <td>${pago['PromocionesID']}</td>
                        <td>${pago['Monto_total']}</td>
                        <td>${metodo}</td>
                        <td>${botonpagar}</td>
                    </tr>
                `;
            }
        }
        cuerpo += `<input type='hidden' id='PagoID'>`;
        container.innerHTML = cuerpo;
    }

    function listarcomprobantes(comprobantes) {
        const container = document.getElementById('tbodycontent');
        cuerpo = '';
        if (Array.isArray(comprobantes)) {
            for (i = 0; i < comprobantes.length; i++) {
                comprobante = comprobantes[i];
                cuerpo += ` 
                    <tr>
                        <td>${comprobante['ID']}</td>
                        <td>${comprobante['Monto']}</td>
                        <td>${comprobante['Fecha_ini_mem']}</td>
                        <td>${comprobante['Fecha_fin_mem']}</td>
                    </tr>
                `;
            }
        }
        container.innerHTML = cuerpo;
    }

    function listarantecedentes(antecedentes) {
        const container = document.getElementById('tbodycontent');
        cuerpo = '';
        if (Array.isArray(antecedentes)) {
            for (i = 0; i < antecedentes.length; i++) {
                antecedente = antecedentes[i];
                cuerpo += ` 
                    <tr>
                        <td>${antecedente['ID']}</td>
                        <td>${antecedente['Fecha']}</td>
                        <td>${antecedente['Diagnostico']}</td>
                        <td>${antecedente['Recomendaciones']}</td>
                        <td>${antecedente['Objetivo']}</td>
                        <td>${antecedente['Peso']}</td>
                        <td>${antecedente['Altura']}</td>
                        <td>${antecedente['IMC']}</td>
                        <td>${antecedente['Fecha_Prox_Consulta']}</td>
                    </tr>
                `;
            }
        }
        container.innerHTML = cuerpo;
    }

    function boton(PagoID) {
        let container = document.getElementById('PagoID');
        container.value = PagoID;
        prepararPago();
    }
</script>

</html>