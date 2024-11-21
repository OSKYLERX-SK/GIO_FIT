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
            <button onclick="showform(2)">GENERAR PAGO</button>
            <button onclick="showform(3)">EDITAR PAGO</button>
            <button onclick="showform(4)">ELIMINAR PAGO</button>
            <button onclick="showform(5)">LISTAR PAGO/COMPROBANTE</button>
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
                generar();
                break;
            case 3:
                editar();
                break;
            case 4:
                eliminar();
                break;
            case 5:
                verpagos();
                break;
        }
    }

    function informacion() {
        const container = document.getElementById("vistascontainer");
        container.innerHTML = ` <h1>INFORMACION</h1><br>
        Nombre: {{$nombre}}<br>
        Correo: {{$correo}}<br> 
        Telefono: {{$telefono}}<br>
        Sexo: {{$sexo}}<br>
        ID: {{$ID}}<br>`;
    }

    function generar() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>GENERAR PAGO</h1>
            <br>
            <form id='formulario'>
                <p id='info'>{{$info}}</p>

                <select id='select'>
                    <option value=' '>NA</option>
                </select>
            </form> 
        `;
        enviar('GenerarGet');
    }

    function editar() {
        const container = document.getElementById('vistascontainer');
        container.innerHTML = `
            <h1>EDITAR PAGO</h1>
            <br>
            <form id='formulario'>
                <p id='info'>{{$info}}</p>

                <label for='ID'>ID:
                    <input name='ID' id='ID' placeholder='ID Pago' required>
                </label>

                <button type='button' onclick='enviar["EditarGet"]'>BUSCAR</button>
            </form> 
        `;
    }

    function ver(){
        /// funcion para ver los comprobantes 
        editar('Listar');
    }

    function enviar(peticion) {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        let data = {
            Peticion: peticion,
            ID: '{{$ID}}',
            _token: token,
        };

        switch (peticion){
            case 'GenerarGet': 
                //no se necesita enviar nada adicional
                break;

            case 'GenerarPost': 
                data['PagoID'] = document.getElementById('ID').value;
                break;

            case 'Eliminar': 
                data['PagoID'] = document.getElementById('ID').value;
                break;

            case 'EditarGet': 
                data['PagoID'] = document.getElementById('ID').value;
                break;

            case 'EditarPost': 
                data['PagoID'] = document.getElementById('ID').value;
                break;

            case 'Listar': 
                data['Pago-Comprobante'] = document.getElementById('Pago-Comprobante').value;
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
                dato = JSON.parse(response);

                switch (datos['Peticion']){
                    case 'GenerarGet': 
                        break;

                    case 'GenerarPost': 
                        generar();
                        pinfo = document.getElementById('info');
                        pinfo.innerHTML = datos['info'];
                        break;

                    case 'EditarGet': 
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
                        listar(datos['Objetos'], datos['PagoComp']);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    function listar(objetos, pagocomp){
        const container = document.getElementById('vistascontainer');
        cuerpo = '';
        switch (pagocomp){
            case 'Pago': 
                contenido = '';
                objetos.foreach(objeto => {
                    contenido+=` <tr>
                                    <td>${objeto['ID']}</td>
                                    <td>${objeto['Metodo_de_pago']}</td>
                                    <td>${objeto['Fecha']}</td>
                                    <td>${objeto['Monto_total']}</td>
                                    <td>${objeto['ClienteID']}</td>
                                    <td>${objeto['AdministradorID']}</td>
                                    <td>${objeto['SuscripcionID']}</td>
                                    <td>${objeto['PromocionesID']}</td>
                                    <td>${objeto['Estado_pago']}</td>
                                </tr>                
                    `;
                });
                cuerpo = `
                    <h1>LISTAR PAGOS</h1>
                    <table> 
                        <thead>
                        <tr> 
                            <th>ID</th>
                            <th>Metodo Pago</th>
                            <th>Fecha</th>
                            <th>Monto total</th>
                            <th>AdminID</th>
                            <th>SuscripcionID</th>
                            <th>PromocionID</th>
                            <th>Estado Pago</th>
                        </tr>
                        </thead>
                        <tbody id='tbodycontent'>
                            ${contenido}
                        </tbody>

                    </table>
                `;
                break 

            case 'Comprobante': 
                contenido = '';
                objetos.foreach(objeto => {
                    contenido+=` <tr>
                                    <td>${objeto['ID']}</td>
                                    <td>${objeto['Monto']}</td>
                                    <td>${objeto['Fecha_ini_mem']}</td>
                                    <td>${objeto['Fecha_fin_mem']}</td>
                                    <td>${objeto['PagoID']}</td>
                                    <td>${objeto['ClienteID']}</td>
                                </tr>                
                    `;
                });
                cuerpo = `
                    <h1>LISTAR PAGOS</h1>
                    <table> 
                        <thead>
                        <tr> 
                            <th>ID</th>
                            <th>Monto</th>
                            <th>FechaInicio</th>
                            <th>FechaFin</th>
                            <th>PagoID</th>
                            <th>ClienteID</th>
                        </tr>
                        </thead>
                        <tbody id='tbodycontent'>
                            ${contenido}
                        </tbody>

                    </table>
                `;

                break;
        }
        container.innerHTML = cuerpo;
    }
</script>


</html>
