<?php
// Obtenemos los permisos una sola vez para eficiencia
//$nav_permisos = $user->misRPTS();

// Definimos la estructura de la rutina para el menú
$menu_rutina = [
    "Inicio"   => [
        'asistencia.php'         => ['label' => 'Entrada / Salida', 'icon' => 'how_to_reg'],
        'evidencias_antes.php'   => ['label' => 'Anaquel Antes', 'icon' => 'history']
    ],
    "Gestión"  => [
        'inventarios.php'  => ['label' => 'Inventarios', 'icon' => 'inventory_2'],
        'agotados.php'     => ['label' => 'Agotados', 'icon' => 'report_problem'],
        'sos.php'          => ['label' => 'SOS', 'icon' => 'straighten'],
        'precios.php'      => ['label' => 'Precios', 'icon' => 'attach_money'],
        'competencia.php'  => ['label' => 'Competencia', 'icon' => 'compare_arrows'],
        'pos.php'          => ['label' => 'Revisión POS', 'icon' => 'shopping_basket']
    ],
    "Cierre"   => [
        'evidencias_despues.php' => ['label' => 'Anaquel Después', 'icon' => 'update']
    ]
];
?>

<nav class="white" role="navigation">
    <div class="nav-wrapper container">
        <a id="logo-container" href="home.php" class="brand-logo">
            <img src="https://mkt-in.com/wp-content/uploads/2023/01/cropped-Header_Logo_Wht-06-1.png" width="80" style="margin-top:10px;">
        </a>
        
        <ul class="right hide-on-med-and-down">
            <li><a href="home.php" class="black-text">Panel Principal</a></li>
            <li><a href="includes/logout.php" class="red-text">Cerrar Sesión</a></li>
        </ul>

        <a href="#" data-target="nav-mobile" class="sidenav-trigger black-text"><i class="material-icons">menu</i></a>
    </div>
</nav>

<ul id="nav-mobile" class="sidenav">
    <li>
        <div class="user-view">
            <div class="background blue darken-4"></div>
            <a href="#user"><img class="circle" src="assets/images/user_avatar.png"></a>
            <a href="#name"><span class="white-text name"><?php echo $user->getNombre(); ?></span></a>
            <a href="#email"><span class="white-text email"><?php echo $user->getUser(); ?></span></a>
        </div>
    </li>
    
    <li><a href="home.php"><i class="material-icons">dashboard</i>Inicio</a></li>
    <li><div class="divider"></div></li>

    <?php 
    foreach ($menu_rutina as $fase => $items) {
        // Verificar si la sección tiene al menos un item permitido
        $render_fase = false;
        foreach ($items as $archivo => $info) {
            if (strpos($nav_permisos, $archivo) !== false) { $render_fase = true; break; }
        }

        if ($render_fase) {
            echo "<li><a class='subheader'>$fase</a></li>";
            foreach ($items as $archivo => $info) {
                if (strpos($nav_permisos, $archivo) !== false) {
                    echo "<li><a href='$archivo'><i class='material-icons tiny'>{$info['icon']}</i>{$info['label']}</a></li>";
                }
            }
            echo "<li><div class='divider'></div></li>";
        }
    }
    ?>

    <li><a href="includes/logout.php" class="red-text"><i class="material-icons red-text">exit_to_app</i>Cerrar Sesión</a></li>
</ul>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('.sidenav');
        var instances = M.Sidenav.init(elems);
    });
</script>