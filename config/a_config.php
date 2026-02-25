<?php
	switch ($_SERVER["SCRIPT_NAME"]) {
		case "vistas/add-event.php":
			$CURRENT_PAGE = "Eventos"; 
			$PAGE_TITLE = "Agregar eventos";
			break;
		case "vistas/add-course.php":
			$CURRENT_PAGE = "addCourse"; 
			$PAGE_TITLE = "Agregar curso";
			break;
		case "vistas/update-course.php":
			$CURRENT_PAGE = "updateCourse"; 
			$PAGE_TITLE = "Modificar curso";
			break;
		default:
			$CURRENT_PAGE = "Index";
			//$PAGE_TITLE = "Welcome to my homepage!";
	}
?>