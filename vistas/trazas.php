<?php include '../templates/header.php'?>

<div class="content">
    <div class="panel-header bg-primary-gradient">
        <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                <div>
                    <h2 class="text-white pb-2 fw-bold">Trazas del Sistema</h2>
                    <h5 class="text-white op-7 mb-2">Registro de actividades realizadas por los usuarios</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="page-inner mt--5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Historial de Trazas</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="basic-datatables" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Usuario</th>
                                        <th>Acción</th>
                                        <th>Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $acceso = new modelo();
                                    $trazas = $acceso->obtener_trazas();
                                    while ($fila = mysqli_fetch_assoc($trazas)) {
                                    ?>
                                        <tr>
                                            <td><?php echo $fila['id_traza']; ?></td>
                                            <td><?php echo $fila['nombre_usuario']; ?></td>
                                            <td><?php echo $fila['accion']; ?></td>
                                            <td><?php echo $fila['fecha']; ?></td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'?>
