<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Tracker In</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700&display=swap" rel="stylesheet">
    <style>
        body { display: flex; min-height: 100vh; flex-direction: column; background: #f4f7f6; font-family: 'Montserrat', sans-serif; }
        main { flex: 1 0 auto; display: flex; align-items: center; justify-content: center; }
        .login-card { padding: 32px 48px 20px 48px; border-radius: 15px; background: white; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btnLogin { width: 100%; border-radius: 25px; height: 45px; font-weight: 600; text-transform: none; font-size: 1.1rem; }
        .error-msg { background-color: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid #ef9a9a; text-align: center; }
    </style>
</head>
<body>
<main>
    <div class="container">
        <div class="row">
            <div class="col s12 m8 l4 offset-m2 offset-l4">
                <center>
                    <img src="https://mkt-in.com/wp-content/uploads/2023/01/cropped-Header_Logo_Wht-06-1.png" width="180" style="margin-bottom: 20px;">
                </center>
                
                <div class="card login-card z-depth-3">
                    <form action="index.php" method="POST">
                        <h5 class="center-align grey-text text-darken-2" style="margin-bottom: 30px; font-weight: 500;">Acceso al Sistema</h5>
                        
                        <?php if(isset($errorLogin)): ?>
                            <div class="error-msg">
                                <i class="material-icons tiny">error</i> <?php echo $errorLogin; ?>
                            </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="input-field col s12">
                                <i class="material-icons prefix">person_outline</i>
                                <input id="username" type="text" name="username" required>
                                <label for="username">Usuario</label>
                            </div>
                            
                            <div class="input-field col s12">
                                <i class="material-icons prefix">lock_outline</i>
                                <input id="password" type="password" name="password" required>
                                <label for="password">Clave de Acceso</label>
                            </div>
                        </div>

                        <div class="row">
                            <button type="submit" class="waves-effect red darken-2 waves-light btn btnLogin">
                                Entrar
                            </button>
                        </div>
                    </form>
                </div>
                <p class="center-align grey-text" style="font-size: 0.8rem;">&copy; 2020 - 2021 Market In</p>
            </div>
        </div>
    </div>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>