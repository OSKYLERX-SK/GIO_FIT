<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil Cliente</title>
    <link rel="stylesheet" href="{{ asset('css/styleperfilcliente.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body onload="info()">
    <div class="dashboard">

        <h1>Perfil Cliente</h1>
        <div class="base">
            <button>Cerrar Sesion</button>
            <button>HOME</button>
        </div>

        <div class="botones">
            <button onclick="showform(1)">INFORMACION</button>
            <button onclick="showform(2)">HISTORIAL DE PAGOS</button>
            <button onclick="showform(3)">SUSCRIPCION</button>
            <button onclick="showform(4)">SEGUIMIENTO</button>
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
        </div>
    </div>
</body>

<script>
    function showform($num) {
        const container = document.getElementById("vistascontainer");
        let cuerpodiv = "";
        switch ($num) {
            case 1:
                cuerpodiv = info();
                break;

            case 2:
                pago();
                break;

            case 3:
                cuerpodiv = suscripcion();
                break;

            case 4:
                cuerpodiv = seguimiento();
                break;

            case 5:
                cuerpodiv = antecedente();
                break;

            default:
                break;
        }
    }

    function info() {
        let cuerpo = `<h1>INFORMACION</h1>
            <br>
                <h2>NOMBRE: {{ $nombre }}</h2><br>
                <h2>CORREO: {{ $correo }}</h2><br>
                <h2>TELEFONO: {{ $telefono }}</h2><br>
                <h2>SEXO: {{ $sexo }}</h2><br>`;
        return cuerpo;
    }

    function pago() {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const data = {
            Peticion:"P",
            ID:{$ID},
        };
        fetch('perfilcliente', {
                method: 'POST', // o 'GET', 'PUT', etc.
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': token
                },
                body: JSON.stringify(data) // Convertir objeto a JSON
            })
            .then(response => response.json())
            .then(data => {
                let tbody = "";
                data.forEach(pago => {
                    tbody += `<tr>
                        <td>${pago.Fecha}</td>
                        <td>${pago.SuscripcionID}</td>
                        <td>${pago.PromocionesID}</td>
                        <td>${pago.Monto_total}</td>
                    </tr>`;
                });

                const container = document.getElementById("vistascontainer");
                container.innerHTML = `<h2>Lista de Pagos</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Suscripcion</th>
                                <th>Promoción</th>
                                <th>Monto Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${tbody}
                        </tbody>
                    </table>`;
            })
            .catch(error => console.error('Error:', error));
        // return `<h2>Lista de Pagos</h2>
        //    <table>
        //        <thead>
        //            <tr>
        //                <th>Fecha</th>
        //                <th>Suscripcion</th>
        //                <th>Promoción</th>
        //                <th>Monto Total</th>
        //            </tr>
        //        </thead>
        //    <!-- Ejemplos de datos -->
        //        <tbody>
        //            <tr>
        //                <td>09/10/2024</td>
        //                <td>Premium-Anual</td>
        //                <td>Descuento 10%</td>
        //                <td>$50.00</td>
        //            </tr>
        //            <tr>
        //                <td>10/10/2024</td>
        //                <td>Básico-Mensual</td>
        //                <td>Ninguna</td>
        //                <td>$30.00</td>
        //            </tr>
        //        </tbody>
        //    </table>`;
    }

    function suscripcion() {
        return `<h2>Lista de Comprobantes</h2>
            <table>
                <thead>
                    <tr>
                        <th>Membresía</th>
                        <th>Plan</th>
                        <th>Fecha de Inicio</th>
                        <th>Fecha de Fin</th>
                    </tr>
                </thead>
            </table>`;
    }

    function seguimiento() {
        return ` <div class="seguimiento-box">
            <div class="info">
                <p><strong>Fecha:</strong> 2024-10-20</p>
                <p><strong>Observaciones:</strong> Buen progreso</p>
                <p><strong>Objetivo:</strong> Mejorar resistencia</p>
                <p><strong>Rutina asignada:</strong> Cardio y fuerza</p>
                <p><strong>Fecha prox seg:</strong> 2024-11-01</p>
            </div>
            <div class="button-container">
                <button class="btn-ver-rut" onclick="window.location.href='logout.html'">Ver Rutina</button>
            </div>
        </div>`;
    }

    function antecedente() {
        return ` <div class="table-container">
            <div class="seguimiento-box">
                <div class="info">
                    <p><strong>Fecha:</strong> 2024-10-20</p>
                    <p><strong>Peso:</strong> Buen progreso</p>
                    <p><strong>IMC:</strong> Mejorar resistencia</p>
                    <p><strong>GC:</strong> Cardio y fuerza</p>
                    <p><strong>MM:</strong> 2024-11-01</p>
                    <p><strong>Diagnostico:</strong> 2024-11-01</p>
                    <p><strong>Recomendaciones:</strong> 2024-11-01</p>
                    <p><strong>Objetivo:</strong> 2024-11-01</p>
                </div>
            </div>
        </div>`;
    }
</script>

</html>
