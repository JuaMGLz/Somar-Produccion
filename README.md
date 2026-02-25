# 📁 Estructura del Proyecto - Somar Promotoría

```
Somar/
│
├── index.php
├── README.md
│
├── 📁 config/                         ← conexión y configuración global
│   ├── conexion.php
│   ├── a_config.php
│   └── db.php
│
├── 📁 core/                           ← clases del sistema
│   ├── user.php
│   ├── user_session.php
│   └── libs/
│       └── fpdf.php
│
├── 📁 includes/                       ← partials HTML compartidos
│   ├── navigation.php
│   ├── head-content.php
│   ├── footer.php
│   └── logout.php
│
├── 📁 assets/                         ← recursos estáticos
│   ├── css/
│   │   ├── home.css
│   │   ├── login.css
│   │   ├── events.css
│   │   └── gallery-grid.css
│   └── js/
│       └── interactivity.js
│
├── 📁 vistas/                         ← todas las páginas del sistema
│   ├── login.php
│   ├── home.php
│   ├── dashboard.php
│   │
│   ├── 📁 campo/                      ← lo que hace el promotor en tienda
│   │   ├── asistencia.php
│   │   ├── salida.php
│   │   ├── ventas.php
│   │   ├── reporte_ventas.php
│   │   ├── inventarios.php
│   │   ├── reporte_inventario.php
│   │   ├── exhibiciones.php
│   │   ├── reporte_exhibiciones.php
│   │   ├── competencia.php
│   │   ├── precios.php
│   │   ├── promociones.php
│   │   ├── canjes.php
│   │   ├── degustacion.php
│   │   ├── agotados.php
│   │   ├── encuesta.php
│   │   ├── encuesta_promocionales.php
│   │   ├── fotoanaquel.php
│   │   ├── evidencias_antes.php
│   │   ├── evidencias_despues.php
│   │   ├── asistencia_supervisor.php
│   │   ├── reporte_asistencia.php
│   │   ├── sos.php
│   │   └── pos.php
│   │
│   ├── 📁 consultas/                  ← reportes y consultas para supervisores
│   │   ├── consulta.php
│   │   ├── consulta_ventas.php
│   │   ├── consulta_exhibiciones.php
│   │   ├── consulta_competencia.php
│   │   ├── consulta_precios.php
│   │   ├── consulta_promociones.php
│   │   ├── como_voy.php
│   │   ├── evidencias.php
│   │   └── monitor_universo.php
│   │
│   └── 📁 admin/                      ← gestión del sistema (solo rol "control")
│       ├── admin_usuarios.php
│       ├── nuevo_usuario.php
│       ├── admin_tiendas.php
│       ├── nueva_tienda.php
│       ├── editar_tienda.php
│       ├── admin_productos.php
│       ├── nuevo_producto.php
│       └── admin_evidencias.php
│
├── 📁 procesos/                       ← lógica backend
│   ├── 📁 ajax/                       ← endpoints AJAX
│   │   ├── ajaxdep.php
│   │   ├── get_drilldown.php
│   │   ├── get_data_charts.php
│   │   └── motor_filtros_universo.php
│   │
│   ├── 📁 guardar/                    ← insertar registros en BD
│   │   ├── guardar_venta.php
│   │   ├── guardar_inventario.php
│   │   ├── guardar_exhibicion.php
│   │   ├── guardar_tienda.php
│   │   ├── guardar_nueva_tienda.php
│   │   ├── guardar_usuario.php
│   │   └── guardar_producto_masivo.php
│   │
│   ├── 📁 eliminar/                   ← eliminar registros de BD
│   │   ├── eliminar_usuario.php
│   │   ├── eliminar_tienda.php
│   │   └── eliminar_producto.php
│   │
│   ├── 📁 actualizar/                 ← actualizar registros en BD
│   │   ├── actualizar_tienda.php
│   │   └── actualizar_asignacion.php
│   │
│   └── 📁 asistencia/                 ← lógica de check-in / check-out
│       ├── registro_asistencia_db.php
│       ├── registro_inventario_db.php
│       ├── validador_asistencia.php
│       └── motor_inventarios.php
│
├── 📁 exports/                        ← generación de archivos descargables
│   ├── 📁 pdf/
│   │   ├── exportar_asistencia.php
│   │   ├── exportar_comp_pdf.php
│   │   ├── exportar_exh_pdf.php
│   │   ├── exportar_promos_pdf.php
│   │   └── exportat_pdf_evidencias.php
│   └── 📁 excel/
│       ├── exportar_comp_xls.php
│       ├── exportar_exh_xls.php
│       ├── exportar_promos_xls.php
│       └── exportar_excel_evidencias.php
│
├── 📁 uploads/                        ← fotos subidas por los promotores
│   └── evidencias/
│       └── ejecucion/
│
└── 📁 database/                       ← base de datos
    └── promotorias.sql
```

---

## 📌 Notas

- **`0envioform.php` y `0envioformresp.php`** son los controladores principales de envío de formularios. Por ahora quedan en la raíz hasta refactorizarlos — idealmente irían a `procesos/guardar/`.
- **`COPIA DE ENVIOV1.PHP`** es código legacy, puede eliminarse cuando se confirme que no se usa.
- **`error_log`** no debe estar en el repositorio — agregar al `.gitignore`.
- Los nombres de archivos en `procesos/` se mantienen igual (con prefijo `guardar_`, `eliminar_`, etc.) para no romper las rutas que ya los llaman desde el frontend.