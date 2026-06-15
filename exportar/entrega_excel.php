<?php
header("Content-Type: application/vnd.ms-excel charset=utf-8");
header("Content-Disposition: attachment; filename=Listado_Entregas" . date("d-m-Y") . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

include "../modelo/conexion.php";
include "../modelo/modelo.php";

$obj = new modelo();
$val = $obj->obtener_entrega();

if (empty($val)) {
    die("<h1 style='color:red;text-align:center;font-family:Calibri;'>No hay estudiantes registrados</h1>");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Listado entregas</title>
    <style>
        body {
            font-family: "Arial";
            font-size: 12pt;
            margin: 2.54cm; /* 1 pulgada = APA 7 */
            line-height: 1.5;
            color: #000;
        }
        h1 {
            font-size: 12pt;
            font-weight: bold;
            text-align: center;
            margin-bottom: 8pt;
            color: #000;
        }
        h2 {
            font-size: 13pt;
            text-align: center;
            margin-top: 20pt;
            margin-bottom: 30pt;
            font-weight: normal;
        }
        .header {
            text-align: center;
            margin-bottom: 30pt;
        }
        .logo {
            display: block;
            margin: 0 auto 15pt;
            width: 110px !important;
            height: auto;
        }
        .institucion {
            font-size: 14pt;
            font-weight: bold;
           
        }
        table {
           
            width: 100%;
            border-collapse: collapse;
            margin-top: 30pt;
            border: 1px solid #000;
        }
        th {
            background-color: #d9e2f3;
            padding: 12px 8px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #000;
            font-size: 11pt;
        }
        td {
            padding: 10px 8px;
            border: 1px solid #000;
            text-align: left;
            vertical-align: middle;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .num {
            text-align: center;
            width: 8%;
        }
        .footer {
            margin-top: 50pt;
            text-align: center;
            font-size: 10pt;
            color: #555;
        }
    </style>
</head>
<body>

<div class="header">
    <?php
    $logo_path = '../assets/img/imagen45.jpg';
    if (file_exists($logo_path)) {
        $tipo = pathinfo($logo_path, PATHINFO_EXTENSION);
        $data = file_get_contents($logo_path);
        $base64 = 'data:image/' . $tipo . ';base64,' . base64_encode($data);
        echo '<img src="' . $base64 . '" class="logo" />';
    }
    ?>
    
</div>

<h1>LISTADO OFICIAL DE ESTUDIANTES</h1>
<h2>Año Lectivo <?= date("Y") . "-" . (date("Y")+1) ?></h2>
<center>
<table>
    <thead>
        <tr style="color:black;">
            <th class="num">N°</th>
            <th>Nombre</th>
													<th>Modulo</th>
													<th>Fecha Entrega</th>
													<th>Fecha Limite</th>
													<th>Estado</th>
        </tr>
    </thead>
    <tbody>
        <?php $num = 1; foreach($val as $data): 
            $nombre_completo = trim($data['nombre'] ?? '') . " " . trim($data['apellidos'] ?? '');
        ?>
        <tr>
            <td class="num"><?= $num++ ?></td>
            <td style="text-transform:uppercase;"><?= htmlspecialchars($nombre_completo) ?></td>

            <td style="text-align:center;"><?= htmlspecialchars($data['modulo'] ?? '') ?></td>
            <td style="text-align:center;"><?= htmlspecialchars($data['fecha_entrega'] ?? '-') ?></td>
             <td style="text-align:center;"><?= htmlspecialchars($data['fecha_limite'] ?? '-') ?></td>
             <td style="text-align:center; color:<?= $data['color'];?>; font-weight: bold;" ><?= htmlspecialchars($data['estado'] ?? '') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</center>
<div class="footer">
    <p>Generado el <?= date("d") . " de " . date("F") . " de " . date("Y") ?> a las <?= date("h:i A") ?><br>
    Aseos-Ismi</p>
</div>

</body>
</html>
