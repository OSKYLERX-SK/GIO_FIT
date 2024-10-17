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
            <p>{{$info}}</p>
            <form action="/register" method="post">
                @csrf
                <input type="text" name="Nombre" placeholder="NOMBRE" required>
                <input type="text" name="ID" placeholder="CI" required>
                <input type="email" name="Correo" placeholder="EMAIL" required>
                <input type="tel" name="Telefono" placeholder="TELEFONO" required>
                <input type="password" name="Contrasena" placeholder="Contrasena" required>
                <label for="Fecha_Nacimiento">FECHA DE NACIMIENTO</label>
                <input type="date" id="Fecha_Nacimiento" name="Fecha_Nacimiento" required>
                <input type="hidden" name="AdminID" value="{{$AdminID}}" required>

                <div> 
                <label><input type="checkbox" name="Roles[]" value="C"> Cliente </label>
                <label><input type="checkbox" name="Roles[]" value="A"> Administrativo </label>
                <label><input type="checkbox" name="Roles[]" value="I"> Instructor </label>
                <label><input type="checkbox" name="Roles[]" value="N"> Nutricionista </label>
                </div>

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