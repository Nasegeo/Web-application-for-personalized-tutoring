<?php 
//print_r($_GET)
require('../../librerias/fpdf/fpdf.php');

include_once $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/configuraciones/bd.php';
$conexionBD=BD::crearIstancia();

function agregarTexto($pdf,$texto,$x,$y,$align='L',$fuente,$size=10,$r=1,$g=1,$b=1){
    $pdf->SetFont($fuente,"",$size);
    $pdf->SetXY($x,$y);
    $pdf->SetTextColor($r,$g,$b);
    $pdf->Cell(0,10,$texto,0,0,$align);
    //$pdf->Text($x, $y, $texto);
}
function agregarImagen($pdf,$imagen,$x,$y){
    $pdf->Image($imagen,$x,$y,0);

}

$idcurso=isset($_GET["idcurso"])?$_GET["idcurso"]:"";
$idalumno=isset($_GET["idalumno"])?$_GET["idalumno"]:"";

$sql="SELECT alumno.nombre, alumno.apellidos,curso.nombre_curso
FROM alumno, curso WHERE alumno.id=:idalumno AND curso.id=:idcurso";
$consulta = $conexionBD->prepare($sql);
$consulta->bindParam(":idalumno",$idalumno);
$consulta->bindParam(":idcurso",$idcurso);
$consulta->execute();
$alumno=$consulta->fetch(PDO::FETCH_ASSOC);


$pdf = new FPDF("L","mm",array(254,194));
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
agregarImagen($pdf,"../src/certificado/certificado.jpg",0,0);
agregarTexto($pdf,ucwords(utf8_decode($alumno['nombre']." ".$alumno['apellidos'])),13,75,'L',"Helvetica",30,0,84,115);
agregarTexto($pdf,$alumno['nombre_curso'],13,132,'L',"Helvetica",30,0,84,115);
agregarTexto($pdf,date("d/m/Y"),99,162,'L',"Helvetica",15,0,84,115);
$pdf->Output();


?>