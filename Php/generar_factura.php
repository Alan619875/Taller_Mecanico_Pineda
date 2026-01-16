<?php
// Asegúrate de que las rutas son correctas
include("conexion.php"); 
require_once('../fpdf186/fpdf.php'); 

class PDF_Report extends FPDF 
{
    private $logoPath = '../img/logotll.png'; 
    private $empresa = 'TALLER MECÁNICO PINEDA SERVICIO AUTOMOTRIZ';

    // ✅ CORRECCIÓN: El diseño del encabezado AHORA ESTÁ AQUÍ DENTRO
    // FPDF ejecutará esto automáticamente en cada página nueva.
    function Header()
    {
        // 1. Logo
        if(file_exists($this->logoPath)){
            $this->Image($this->logoPath, 10, 8, 30); 
        }

        // 2. Título de la Empresa
        $this->SetFont('Arial', 'B', 15);
        $this->SetTextColor(94, 61, 54); // Marrón
        $this->SetY(10); 
        // Usamos $this->empresa para el texto
        $this->Cell(0, 10, utf8_decode($this->empresa), 0, 1, 'C'); 

        // 3. Subtítulo
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 7, utf8_decode('Reporte Detallado de Servicio'), 0, 1, 'C');

        // 4. Salto de línea final para separar del contenido
        $this->Ln(15); 
    }

    function Footer()
    {
        $this->SetY(-15); 
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(150, 150, 150); 
        $this->Cell(0, 10, '', 0, 0, 'C'); 
        $this->Cell(0, 10, utf8_decode('© 2025 Pineda Servicio Automotriz'), 0, 0, 'R');
    }

    function SectionTitle($title, $colorR, $colorG, $colorB) {
        $this->SetFont('Arial', 'B', 12);
        $this->SetFillColor($colorR, $colorG, $colorB);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(0, 8, utf8_decode($title), 1, 1, 'L', true);
        $this->SetTextColor(0, 0, 0); 
        $this->SetFont('Arial', '', 11);
    }
}

// --- LÓGICA DE CONSULTA ---

$idr = isset($_GET['idr']) ? intval($_GET['idr']) : 0;
$obj = new OperacionesBd;

if ($idr == 0) { die("Error: ID de servicio no proporcionado."); }

// 1. Consulta Principal (Datos)
$sql = "SELECT 
    s.id_servicio, s.fecha_servicio, s.kilometraje, s.descripcion_trabajo,
    s.costo_servicio, s.estado_servicio,
    ts.descripcion AS tipo_servicio,
    v.marca, v.modelo, v.placas, v.año,
    c.nombre AS nombre_cliente, c.apellidos AS apellido_cliente, c.telefono, c.email, c.direccion
FROM servicio s
JOIN tipo_servicio ts ON s.id_tipo_servicio = ts.id_tipo_servicio
JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
JOIN cliente c ON v.id_cliente = c.id_cliente
WHERE s.id_servicio = $idr";

$datos = $obj->mostrardatos($sql);

if (!$datos || empty($datos[0])) { die("Error: No se encontraron datos."); }
$servicio = $datos[0];

// 2. Consulta de Imágenes (Fotografía)
$sqlFotos = "SELECT 
                ruta_imagen_nueva, 
                descripcion_foto_nueva, 
                ruta_imagen_dañana, 
                descripcion_foto_dañada 
             FROM fotografia WHERE id_servicio = $idr";
$fotos = $obj->mostrardatos($sqlFotos);


// --- GENERAR PDF ---
$pdf = new PDF_Report('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();

// 🛑 ELIMINADO: El código manual del encabezado que estaba aquí se movió adentro de la clase.

$pdf->SetFont('Arial', '', 10);

// --- I. DATOS DEL CLIENTE ---
$pdf->SectionTitle('I. Datos del Cliente', 94, 61, 54); 
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(40, 6, 'Cliente:', 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->Cell(0, 6, utf8_decode($servicio['nombre_cliente'] . ' ' . $servicio['apellido_cliente']), 0, 1, 'L');
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(40, 6, utf8_decode('Teléfono:'), 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->Cell(60, 6, $servicio['telefono'], 0, 0, 'L');
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(30, 6, utf8_decode('Email:'), 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->Cell(0, 6, utf8_decode($servicio['email']), 0, 1, 'L');
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(40, 6, utf8_decode('Dirección:'), 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->MultiCell(0, 6, utf8_decode($servicio['direccion']), 0, 'L');
$pdf->Ln(5);

// --- II. DATOS DEL VEHÍCULO ---
$pdf->SectionTitle(utf8_decode('II. Datos del Vehículo'), 220, 115, 23); 
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(40, 6, 'Marca y Modelo:', 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->Cell(60, 6, utf8_decode($servicio['marca'] . ' ' . $servicio['modelo']), 0, 0, 'L');
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(30, 6, utf8_decode('Placas:'), 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->Cell(0, 6, utf8_decode($servicio['placas']), 0, 1, 'L');
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(40, 6, utf8_decode('Año:'), 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->Cell(0, 6, $servicio['año'], 0, 1, 'L');
$pdf->Ln(5);

// --- III. DETALLES DEL SERVICIO ---
$pdf->SectionTitle('III. Detalles del Servicio', 94, 61, 54); 
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(40, 6, 'Servicio:', 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->Cell(60, 6, utf8_decode($servicio['tipo_servicio']), 0, 0, 'L');
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(30, 6, utf8_decode('Fecha:'), 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->Cell(0, 6, $servicio['fecha_servicio'], 0, 1, 'L');
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(40, 6, utf8_decode('Kilometraje:'), 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->Cell(0, 6, $servicio['kilometraje'], 0, 1, 'L');
$pdf->SetFont('Arial', 'B', 10); $pdf->Cell(40, 6, utf8_decode('Descripción:'), 0, 0, 'L');
$pdf->SetFont('Arial', '', 10); $pdf->MultiCell(0, 6, utf8_decode($servicio['descripcion_trabajo']), 0, 'L');
$pdf->Ln(5);

// Costo Total
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(94, 61, 54);
$pdf->Cell(140, 10, 'Costo Total:', 0, 0, 'R');
$pdf->SetFillColor(220, 115, 23);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(40, 10, '$' . number_format($servicio['costo_servicio'], 2), 1, 1, 'C', true);
$pdf->Ln(10);

// --- IV. EVIDENCIA FOTOGRÁFICA ---
if (!empty($fotos)) {
    // Verificar si queda espacio en la página
    if ($pdf->GetY() > 200) {
        $pdf->AddPage();
    }

    $pdf->SetTextColor(0); // Negro
    $pdf->SectionTitle(utf8_decode('IV. Evidencia Fotográfica'), 100, 100, 100); // Gris oscuro
    $pdf->Ln(5);

    // Configuración
    $xStart = 10;
    $yStart = $pdf->GetY();
    $imgWidth = 80; // Ancho para 2 imágenes por fila
    $imgHeight = 60; 
    $margin = 10;
    $currentX = $xStart;
    $currentY = $yStart;
    
    foreach ($fotos as $foto) {
        // --- 1. PROCESAR IMAGEN "ANTES" (DAÑADA) ---
        if (!empty($foto['ruta_imagen_dañana'])) {
            $ruta = '../' . $foto['ruta_imagen_dañana'];
            
            if (file_exists($ruta)) {
                // Verificar salto de página
                if ($currentY + $imgHeight + 10 > 270) {
                    $pdf->AddPage();
                    $currentY = 35; // Reinicia Y dejando espacio para el encabezado automático
                    $currentX = $xStart;
                }

                // Etiqueta
                $pdf->SetXY($currentX, $currentY);
                $pdf->SetFont('Arial', 'B', 8);
                $pdf->SetTextColor(200, 0, 0); // Rojo
                $pdf->Cell($imgWidth, 5, 'ANTES (DANADA)', 0, 1, 'C');

                // Imagen
                $pdf->Image($ruta, $currentX, $currentY + 5, $imgWidth, $imgHeight);
                
                // Descripción
                if (!empty($foto['descripcion_foto_dañada'])) {
                    $pdf->SetXY($currentX, $currentY + $imgHeight + 6);
                    $pdf->SetFont('Arial', 'I', 8);
                    $pdf->SetTextColor(0);
                    $pdf->MultiCell($imgWidth, 4, utf8_decode($foto['descripcion_foto_dañada']), 0, 'C');
                }
            }
            // Mover a la siguiente columna
            $currentX += $imgWidth + $margin;
        }

        // --- 2. PROCESAR IMAGEN "DESPUÉS" (NUEVA) ---
        if (!empty($foto['ruta_imagen_nueva'])) {
            $ruta = '../' . $foto['ruta_imagen_nueva'];
            
            if (file_exists($ruta)) {
                // Si no hubo foto "antes", revisamos posición
                if (empty($foto['ruta_imagen_dañana'])) {
                     if ($currentY + $imgHeight + 10 > 270) {
                        $pdf->AddPage();
                        $currentY = 35; // Dejar espacio para encabezado
                        $currentX = $xStart;
                    }
                }

                // Etiqueta
                $pdf->SetXY($currentX, $currentY);
                $pdf->SetFont('Arial', 'B', 8);
                $pdf->SetTextColor(0, 100, 0); // Verde
                $pdf->Cell($imgWidth, 5, 'DESPUES (NUEVA)', 0, 1, 'C');

                // Imagen
                $pdf->Image($ruta, $currentX, $currentY + 5, $imgWidth, $imgHeight);
                
                // Descripción
                if (!empty($foto['descripcion_foto_nueva'])) {
                    $pdf->SetXY($currentX, $currentY + $imgHeight + 6);
                    $pdf->SetFont('Arial', 'I', 8);
                    $pdf->SetTextColor(0);
                    $pdf->MultiCell($imgWidth, 4, utf8_decode($foto['descripcion_foto_nueva']), 0, 'C');
                }
            }
        }

        // Salto de línea para el siguiente par de fotos
        $currentX = $xStart;
        $currentY += $imgHeight + 20; 
    }
}

$pdf->Output('Reporte_Servicio_' . $idr . '.pdf', 'I');
?>