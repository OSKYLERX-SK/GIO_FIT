<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerrar Sesión</title>
    <link rel="stylesheet" href="{{asset('css/stylelogout.css')}}">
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
            <h2>CERRAR SESIÓN</h2>
            <p>¿Estás seguro que quieres cerrar sesión?</p>
            <form>
                <div class="buttons">
                    <button class="btn" onclick="window.location.href='/'">SI</button>
                    <button class="btn" type="submit" name="No" value="true" >NO</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>