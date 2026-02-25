<?php
/**
 * MOTOR LÓGICO DE UNIVERSO - 7 FILTROS + CASCADA
 */
error_reporting(0);
include_once $_SERVER['DOCUMENT_ROOT'] . '/Somar/config/conexion.php';
header('Content-Type: application/json');

// Captura de filtros (pueden venir como arrays por multiselect)
$area       = $_POST['area'] ?? [];
$territorio = $_POST['territorio'] ?? [];
$canal      = $_POST['canal'] ?? [];
$holding    = $_POST['holding'] ?? [];
$formato    = $_POST['formato'] ?? [];
$username_f = $_POST['username'] ?? [];
$nombre_f   = $_POST['nombre'] ?? [];
$search     = $_POST['search'] ?? '';

$where = " WHERE 1=1 ";
$params = [];

// Función para procesar filtros IN
function aplicarFiltro($col, $datos, &$where, &$params) {
    if (!empty($datos) && is_array($datos)) {
        $placeholders = implode(',', array_fill(0, count($datos), '?'));
        $where .= " AND $col IN ($placeholders)";
        foreach ($datos as $v) { $params[] = $v; }
    }
}

aplicarFiltro('area', $area, $where, $params);
aplicarFiltro('territorio', $territorio, $where, $params);
aplicarFiltro('canal', $canal, $where, $params);
aplicarFiltro('holding', $holding, $where, $params);
aplicarFiltro('formato', $formato, $where, $params);
aplicarFiltro('username', $username_f, $where, $params);
aplicarFiltro('nombre', $nombre_f, $where, $params);

if (!empty($search)) {
    $where .= " AND (tienda LIKE ? OR num_tienda LIKE ? OR sap LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}

try {
    // 1. Usuarios activos (puesto promotor) para asignar en la tabla
    $stmtU = $pdo->query("SELECT username, nombre FROM usuarios WHERE puesto = 'promotor' ORDER BY nombre ASC");
    $listaUsuarios = $stmtU->fetchAll(PDO::FETCH_ASSOC);

    // 2. Consulta de tiendas filtradas
    $sql = "SELECT id, area, territorio, canal, holding, formato, num_tienda, tienda, username FROM universo_tiendas $where ORDER BY tienda ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $tiendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $html_tabla = "";
    if(count($tiendas) > 0){
        foreach ($tiendas as $t) {
            $select = "<select class='select-asignar' onchange='actualizarAsignacion({$t['id']}, this.value)' style='width:100%;'>";
            $select .= "<option value=''>Sin asignar</option>";
            foreach ($listaUsuarios as $u) {
                $selected = ($u['username'] == $t['username']) ? 'selected' : '';
                $select .= "<option value='{$u['username']}' $selected>{$u['nombre']}</option>";
            }
            $select .= "</select>";

            $html_tabla .= "<tr>
                <td>{$t['area']}</td>
                <td>{$t['territorio']}</td>
                <td>{$t['canal']}</td>
                <td>{$t['holding']}</td>
                <td>{$t['formato']}</td>
                <td>{$t['num_tienda']}</td>
                <td><b>{$t['tienda']}</b></td>
                <td>$select</td>
                <td class='center'><i class='material-icons red-text pointer' onclick='eliminarTienda({$t['id']})'>delete</i></td>
            </tr>";
        }
    } else {
        $html_tabla = "<tr><td colspan='9' class='center grey-text'>No se encontraron resultados</td></tr>";
    }

    // 3. Función para recalcular opciones (Cascada Dinámica)
    function getOpts($pdo, $col, $w, $p) {
        $st = $pdo->prepare("SELECT DISTINCT $col FROM universo_tiendas $w AND $col != '' ORDER BY $col ASC");
        $st->execute($p);
        return $st->fetchAll(PDO::FETCH_COLUMN);
    }

    echo json_encode([
        'tabla'   => $html_tabla,
        'conteo'  => count($tiendas),
        'filtros' => [
            'area'       => getOpts($pdo, 'area', $where, $params),
            'territorio' => getOpts($pdo, 'territorio', $where, $params),
            'canal'      => getOpts($pdo, 'canal', $where, $params),
            'holding'    => getOpts($pdo, 'holding', $where, $params),
            'formato'    => getOpts($pdo, 'formato', $where, $params),
            'username'   => getOpts($pdo, 'username', $where, $params),
            'nombre'     => getOpts($pdo, 'nombre', $where, $params)
        ]
    ]);

} catch (PDOException $e) {
    echo json_encode(['tabla' => 'Error: ' . $e->getMessage()]);
}
