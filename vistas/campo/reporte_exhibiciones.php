<?php
include_once 'includes/conexion.php';
include_once 'includes/user.php';
include_once 'includes/user_session.php';

$userSession = new UserSession();
$user = new User();
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit(); }
$user->setUser($userSession->getCurrentUser());

$u_actual = $user->getUser();

// Validar Asistencia
$checkAsis = $pdo->prepare("SELECT tienda FROM asistencia WHERE username = ? AND fecha = ? AND activo = 1 LIMIT 1");
$checkAsis->execute([$u_actual, date("Y-m-d")]);
$asis = $checkAsis->fetch(PDO::FETCH_ASSOC);

if(!$asis){
    echo "<script>alert('Debes marcar asistencia primero'); window.location='home.php';</script>";
    exit();
}

// Obtener productos de Somar (Filtrado por marca del usuario)
$queryProd = $pdo->prepare("SELECT sku_desc FROM productos WHERE marca = 'somar' GROUP BY sku_desc ORDER BY sku_desc ASC");
$queryProd->execute();
$productos = $queryProd->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("includes/head-content.php"); ?>
    <style>
        .productos-list { max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 10px; background: #fff; margin-bottom: 20px; }
        .photo-frame { border: 2px dashed #0d47a1; padding: 20px; border-radius: 10px; background: #e3f2fd; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body class="grey lighten-4">
    <?php include("includes/navigation.php"); ?>
    <div class="container">
        <div class="card" style="margin-top:20px; border-radius:15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <div class="card-content">
                <span class="card-title blue-text text-darken-4"><b><i class="material-icons left">stars</i>Exhibición Adicional</b></span>
                <p>Tienda activa: <span class="blue-text bold"><?php echo $asis['tienda']; ?></span></p>
                <hr>
                
                <form action="procesos/guardar_exhibicion.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="tienda" value="<?php echo $asis['tienda']; ?>">
                    <input type="hidden" name="usuario" value="<?php echo $u_actual; ?>">

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <label class="active">Tipo de Exhibición</label>
                            <select name="tipo_exhibicion" class="browser-default" required style="border: 1px solid #9e9e9e; border-radius:8px; height: 45px;">
                                <option value="" disabled selected>Selecciona una opción...</option>
                                <option value="Cabecera">Cabecera</option>
                                <option value="Gondola">Góndola</option>
                                <option value="Isla">Isla</option>
                                <option value="Botadero">Botadero</option>
                                <option value="Arete">Arete</option>
                                <option value="Tira de impulso">Tira de impulso</option>
                            </select>
                        </div>

                        <div class="input-field col s12 m6">
                            <input type="number" name="capacidad" id="capacidad" required min="1">
                            <label for="capacidad">Capacidad (Piezas)</label>
                        </div>

                        <div class="col s12">
                            <label style="font-size: 1rem; color: #0d47a1;"><b>Productos Exhibidos:</b></label>
                            <div class="productos-list">
                                <?php foreach($productos as $p): ?>
                                <p style="margin: 5px 0;">
                                    <label>
                                        <input type="checkbox" name="productos[]" value="<?php echo $p['sku_desc']; ?>" class="filled-in" />
                                        <span class="black-text"><?php echo $p['sku_desc']; ?></span>
                                    </label>
                                </p>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col s12">
                            <div class="photo-frame">
                                <label class="blue-text text-darken-4 bold"><i class="material-icons left">camera_alt</i>Captura de Evidencia</label>
                                <div class="file-field input-field">
                                    <div class="btn blue darken-4">
                                        <span>Cámara/Galería</span>
                                        <input type="file" name="foto_exhibicion" accept="image/*" capture="camera" required>
                                    </div>
                                    <div class="file-path-wrapper">
                                        <input class="file-path validate" type="text" placeholder="Sube o toma la foto">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="input-field col s12">
                            <textarea name="observaciones" id="observaciones" class="materialize-textarea"></textarea>
                            <label for="observaciones">Observaciones</label>
                        </div>
                    </div>

                    <button type="submit" class="btn-large blue darken-4 waves-effect" style="width:100%; border-radius:30px;">
                        Guardar Evidencia <i class="material-icons right">send</i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <br>
    <?php include("includes/footer.php"); ?>
</body>
</html>