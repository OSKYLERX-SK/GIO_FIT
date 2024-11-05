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
            <button onclick="showform(2)">REGISTRAR PAGO</button>
            <button onclick="showform(3)">EDITAR PAGO</button>
            <button onclick="showform(4)">ELIMINAR PAGO</button>
            <button onclick="showform(5)">VER COMPROBANTES</button>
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
                vercomprobantes();
                break;
        }
    }

    function informacion() {
        const container = document.getElementById("vistascontainer");
        container.innerHTML = ` <h1>INFORMACION</h1><br>
        <h2>Nombre: {{$nombre}}</h2><br>
        <h2>Correo: {{$correo}}</h2><br> 
        <h2>Telefono: {{$telefono}}</h2><br>
        <h2>Sexo: {{$sexo}}</h2><br>
        <h2>ID: {{$ID}}</h2><br>`;
    }

    function registrar() {
        enviar('R');
    }

    function editar() {
        enviar('U');
    }

    function enviar(peticion) {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const container = document.getElementById("vistascontainer");
        const data = {
            Peticion: peticion,
            ID: {
                {
                    $ID
                }
            },
            _token: token,
        };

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
                cuerpo = `<h2>Lista de Pagos</h2>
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
                        </table>`;

                const container = document.getElementById("vistascontainer");
                container.innerHTML = cuerpo;
                // Agregar el contenido generado al tbody de la tabla
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }
</script>


</html>
