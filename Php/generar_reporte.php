<?php
// Asegúrate de que las rutas son correctas
include("conexion.php"); 
require_once('../fpdf186/fpdf.php'); 

// --- LÓGICA DE CONSULTA (IGUAL QUE ANTES) ---
$idr = isset($_GET['idr']) ? intval($_GET['idr']) : 0;
$obj = new OperacionesBd;

if ($idr == 0) { die("Error: ID no proporcionado."); }

$sql = "SELECT 
    s.id_servicio, s.fecha_servicio, s.kilometraje, s.descripcion_trabajo,
    s.costo_servicio, 
    ts.descripcion AS tipo_servicio,
    v.marca, v.modelo, v.placas, v.año,
    c.nombre AS nombre_cliente, c.apellidos AS apellido_cliente, c.telefono
FROM servicio s
JOIN tipo_servicio ts ON s.id_tipo_servicio = ts.id_tipo_servicio
JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
JOIN cliente c ON v.id_cliente = c.id_cliente
WHERE s.id_servicio = $idr";

$datos = $obj->mostrardatos($sql);

if (!$datos || empty($datos[0])) { die("Error: No hay datos."); }
$servicio = $datos[0];

// --- CONFIGURACIÓN DEL TICKET ---

// Definimos un tamaño personalizado: 80mm de ancho x largo variable (ej. 200mm)
// Si tu ticket es más largo, aumenta el 200.
$pdf = new FPDF('P', 'mm', array(80, 220)); 

$pdf->AddPage();
$pdf->SetMargins(4, 4, 4); // Márgenes pequeños (4mm) para aprovechar el papel
$pdf->SetAutoPageBreak(true, 2);

// --- CABECERA DEL TICKET ---

// 1. Logo (Centrado y pequeño)
// Ajusta la posición X (25) según el ancho de tu imagen para que quede centrada
// Si no carga la imagen, comenta esta línea.
$pdf->Image('../img/logotll.png', 28, 2, 24); 
$pdf->Ln(15); // Espacio que ocupa el logo

// 2. Datos del Taller
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->MultiCell(0, 5, utf8_decode('PINEDA SERVICIO AUTOMOTRIZ'), 0, 'C');
$pdf->SetFont('Arial', '', 8);
$pdf->MultiCell(0, 4, utf8_decode('Especialistas en Mecánica General'), 0, 'C');
$pdf->Ln(2);

// Separador de guiones
$pdf->Cell(0, 4, '-------------------------------------------------------', 0, 1, 'C');

// --- DATOS GENERALES ---
$pdf->SetFont('Arial', '', 8);
$pdf->Cell(0, 5, 'Folio: #' . $servicio['id_servicio'], 0, 1, 'L');
$pdf->Cell(0, 5, 'Fecha: ' . $servicio['fecha_servicio'], 0, 1, 'L');
$pdf->Cell(0, 4, '-------------------------------------------------------', 0, 1, 'C');

// --- CLIENTE ---
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 5, 'CLIENTE:', 0, 1, 'L');
$pdf->SetFont('Arial', '', 8);
$pdf->MultiCell(0, 4, utf8_decode($servicio['nombre_cliente'] . ' ' . $servicio['apellido_cliente']), 0, 'L');
$pdf->Cell(0, 5, 'Tel: ' . $servicio['telefono'], 0, 1, 'L');
$pdf->Ln(1);

// --- VEHÍCULO ---
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 5, utf8_decode('VEHÍCULO:'), 0, 1, 'L');
$pdf->SetFont('Arial', '', 8);
$pdf->Cell(0, 4, utf8_decode($servicio['marca'] . ' ' . $servicio['modelo'] . ' (' . $servicio['año'] . ')'), 0, 1, 'L');
$pdf->Cell(0, 4, 'Placas: ' . utf8_decode($servicio['placas']), 0, 1, 'L');
$pdf->Cell(0, 4, 'Km: ' . $servicio['kilometraje'], 0, 1, 'L');
$pdf->Cell(0, 4, '-------------------------------------------------------', 0, 1, 'C');

// --- DETALLE DEL SERVICIO ---
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 5, 'SERVICIO REALIZADO:', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 8);
$pdf->MultiCell(0, 4, utf8_decode($servicio['tipo_servicio']), 0, 'L');
$pdf->Ln(1);

$pdf->SetFont('Arial', '', 8);
// MultiCell es vital aquí para que el texto baje si es largo
$pdf->MultiCell(0, 4, utf8_decode($servicio['descripcion_trabajo']), 0, 'J'); 
$pdf->Ln(3);

$pdf->Cell(0, 4, '-------------------------------------------------------', 0, 1, 'C');

// --- TOTAL ---
$pdf->Ln(2);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(40, 6, 'TOTAL:', 0, 0, 'L');
$pdf->Cell(0, 6, '$' . number_format($servicio['costo_servicio'], 2), 0, 1, 'R');
$pdf->Ln(2);

// --- PIE DEL TICKET ---
$pdf->SetFont('Arial', '', 8);
$pdf->MultiCell(0, 4, utf8_decode('¡Gracias por su preferencia!'), 0, 'C');
$pdf->Ln(2);
$pdf->SetFont('Arial', 'I', 7);
$pdf->MultiCell(0, 4, utf8_decode('Cualquier duda o aclaración conservar este ticket.'), 0, 'C');

// Salida
$pdf->Output('Ticket_' . $idr . '.pdf', 'I');
?>