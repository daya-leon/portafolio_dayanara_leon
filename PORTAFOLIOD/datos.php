<?php
$seccion = $_GET['seccion'] ?? '';

$datos = [
    "maq" => [
        "titulo" => "Maquila - Maqtechnology",
        "fecha" => "Experiencia Laboral",
        "descripcion" => "Manipulación de cajas en cambio de corrugado, cambio de plegadiza y manejo de maquinaria de impresión VIDEOJET."
    ],
    "eventos" => [
        "titulo" => "Logística en Eventos",
        "fecha" => "Logística y Servicio",
        "descripcion" => "Control de inventario de cristalería, coordinación de despacho de platos y mantenimiento de estándares de orden."
    ],
    "educacion" => [
        "titulo" => "Desarrollo de Software",
        "fecha" => "2024 - Presente (4to Semestre)",
        "descripcion" => "Instituto Tecnológico Vida Nueva. Formación en Python, Java, SQL, Redes y Desarrollo Web."
    ]
];

if (array_key_exists($seccion, $datos)) {
    echo json_encode($datos[$seccion]);
} else {
    echo json_encode(["titulo" => "Error", "descripcion" => "No se encontró información."]);
}
?>