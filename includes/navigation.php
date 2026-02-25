<?php
// Mantenemos la lógica de permisos
$nav_permisos_safe = isset($nav_permisos) ? $nav_permisos : "";

$menu_rutina = [
    "Inicio"   => [
        'asistencia.php'         => ['label' => 'Entrada / Salida', 'icon' => 'how_to_reg'],
        'evidencias_antes.php'   => ['label' => 'Anaquel Antes', 'icon' => 'history']
    ],
    "Gesti&oacute;n"  => [
        'inventarios.php'  => ['label' => 'Inventarios', 'icon' => 'inventory_2'],
        'agotados.php'     => ['label' => 'Agotados', 'icon' => 'report_problem'],
        'sos.php'          => ['label' => 'SOS', 'icon' => 'straighten'],
        'precios.php'      => ['label' => 'Precios', 'icon' => 'attach_money'],
        'competencia.php'  => ['label' => 'Competencia', 'icon' => 'compare_arrows'],
        'pos.php'          => ['label' => 'Revisi&oacute;n POS', 'icon' => 'shopping_basket']
    ],
    "Cierre"   => [
        'evidencias_despues.php' => ['label' => 'Anaquel Despu&eacute;s', 'icon' => 'update']
    ]
];
?>
<style>
    /* RESET DE HEADER Y NAV */
    header { 
        margin: 0 !important; 
        padding: 0 !important; 
    }

    .navbar-fixed { 
        z-index: 1000;
        top: 0 !important;
        height: 64px; /* Altura estándar de Materialize */
    }

    nav {
        top: 0 !important;
        box-shadow: none !important;
        border-bottom: 1px solid #f0f0f0 !important;
    }

    .brand-logo img { 
        height: 35px; /* Ajuste ligeramente menor para centrar mejor */
        margin-top: 14px; 
    }

    nav i.left { margin-right: 8px; }
    .bold-menu { font-weight: 600 !important; }

    /* Ajuste para el sidenav */
    .sidenav .user-view {
        padding: 32px 32px 0;
        margin-bottom: 8px;
    }

    body {
    padding-top: 0 !important;
    margin-top: 0 !important;
    }

    html {
        margin-top: 0 !important;
    }


</style>

<header>
    <div class="navbar-fixed">
        <nav class="white" role="navigation">
                <a id="logo-container" href="/Somar/vistas/home.php" class="brand-logo">
                    <img src="https://mkt-in.com/wp-content/uploads/2023/01/cropped-Header_Logo_Wht-06-1.png" alt="Logo">
                </a>
                
                <ul class="right hide-on-med-and-down">
                    <li><a href="/Somar/vistas/home.php" class="black-text bold-menu">Panel Principal</a></li>
                    <li>
                        <a href="/Somar/includes/logout.php" class="red-text bold-menu" style="display: flex; align-items: center;">
                            <i class="material-icons left red-text">exit_to_app</i>Cerrar Sesi&oacute;n
                        </a>
                    </li>
                </ul>

                <a href="#" data-target="nav-mobile" class="sidenav-trigger black-text"><i class="material-icons">menu</i></a>
            </div>
        </nav>
    </div>

    <ul id="nav-mobile" class="sidenav">
        <li>
            <div class="user-view">
                <div class="background blue darken-4"></div>
                <a href="#user"><img class="circle" src="/Somar/assets/images/user_avatar.png" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo $user->getNombre(); ?>&background=random'"></a>
                <a href="#name"><span class="white-text name"><?php echo $user->getNombre(); ?></span></a>
                <a href="#email"><span class="white-text email"><?php echo $user->getUser(); ?></span></a>
            </div>
        </li>
        <li><a href="/Somar/vistas/home.php"><i class="material-icons">dashboard</i>Inicio</a></li>
        <li><div class="divider"></div></li>

        <?php 
        foreach ($menu_rutina as $fase => $items) {
            $render_fase = false;
            foreach ($items as $archivo => $info) {
                if (strpos($nav_permisos_safe, $archivo) !== false) { $render_fase = true; break; }
            }
            if ($render_fase) {
                echo "<li><a class='subheader'>$fase</a></li>";
                foreach ($items as $archivo => $info) {
                    if (strpos($nav_permisos_safe, $archivo) !== false) {
                        $href = "/Somar/vistas/campo/" . $archivo;
                        echo "<li><a href='$href'><i class='material-icons tiny'>{$info['icon']}</i>{$info['label']}</a></li>";
                    }
                }
                echo "<li><div class='divider'></div></li>";
            }
        }
        ?>
        <li><a href="/Somar/includes/logout.php" class="red-text"><i class="material-icons red-text">exit_to_app</i>Cerrar Sesi&oacute;n</a></li>
    </ul>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('.sidenav');
        M.Sidenav.init(elems);
    });
</script>
