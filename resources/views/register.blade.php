<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="{{asset('css/styleregister.css')}}">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h1>N<br>
                O<br>
                V<br>
                A<br>
                F<br>
                I<br>
                T
            </h1>
        </div>
        <div class="form-container">
            <h2>REGISTRO</h2>
            <p>Rellene los datos para su perfil</p>
            <form action="/register" method="post">
                @csrf
                <input type="text" name="Nombre" placeholder="NOMBRE" required>
                <input type="text" name="ID" placeholder="CI" required>
                <input type="email" name="Correo" placeholder="EMAIL" required>
                <input type="tel" name="Telefono" placeholder="TELEFONO" required>
                <label for="Fecha_Nacimiento">FECHA DE NACIMIENTO</label>
                <input type="date" id="Fecha_Nacimiento" name="Fecha_Nacimiento" required>

                <label for="roles">SELECCIONE UN ROL:</label>
                <select multiple size=1 id="roles" name="Roles">
                    <option value="C">Cliente</option>
                    <option value="I">Instructor</option>
                    <option value="A">Administrativo</option>
                    <option value="N">Nutricionista</option>
                </select>
                
                <div class="radio-group">
                    <label>SEXO</label>
                    <label><input type="radio" name="Sexo" value="M" required> MASCULINO</label>
                    <label><input type="radio" name="Sexo" value="F" required> FEMENINO</label>
                </div>
                <button type="submit" class="btn">REGISTRAR</button>
            </form>
        </div>
    </div>
</body>
</html>