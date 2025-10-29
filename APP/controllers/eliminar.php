<?php
require_once "../config/connection.php";
require_once "../models/persona.model.php";
echo json_encode(Persona::eliminarDato($_POST["id"]));
?>