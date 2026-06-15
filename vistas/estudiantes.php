<?php include '../templates/header.php'?>

<div id="toast-container"></div>
			<div class="content">
				<div class="page-inner">
					<div class="page-header">
						<h4 class="page-title">Estudiantes</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="../vistas/index.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Tabla</a>
							</li>
							
						</ul>
					</div>
					
					<div class="row">
						

						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="d-flex align-items-center">
										<a class="btn btn-primary btn-round" href="../form/formestudiante.php" >
											<i class="fa fa-plus"></i>
											Estudiante 
										</a>																				
									</div>
									<div class="card-head-row">
										
										<div class="card-tools">
																						
											<button type="button" data-toggle="tooltip" title="" class="btn btn-icon  btn-round btn-default" data-original-title="Imprimir"><i class="fa fa-print"></i></button>
											<button  onclick="window.location='../exportar/estudiante_excel.php'" type="button" data-toggle="tooltip" title="" class="btn btn-icon  btn-round btn-default" data-original-title="Excel"><i class="fas fa-file-excel"></i></button>
											<button onclick="window.location='../exportar/estudiante_word.php'" type="button" data-toggle="tooltip" title="" class="btn btn-icon  btn-round btn-default" data-original-title="Pdf"><i class="far fa-file-pdf"></i></button>
											
										</div>
									</div>
								</div>
								<div class="card-body">
									<!-- Modal -->
									

									<div class="table-responsive">
										<table id="add-row" class="display table table-striped table-hover" >
											<thead>
												<tr>
													<th>ID</th>
													<th>Estudiante</th>
													<th>Grupo</th>
													<th>Sexo</th>
													<th style="width: 10%">Acciones</th>
												</tr>
											</thead>
											
											<tbody>
												    <?php
                        
                                                       $obj = new modelo();
                                                        $val = $obj->obtener_estudiante();
                                                        
														   $num = 1;
                                                          foreach ($val as $data) {  ?>
												   <tr>
													<td> <?php echo $num++; ?></td>
                                                    <td> <?php echo $data['nombre'] . ' ' . $data['apellidos']; ?></td>
													<td> <?php echo $data['nombre_grupo']; ?></td>
													<td> <?php echo $data['sexo']; ?></td>																										
													<td>
														<div class="form-button-action">
															
															<a href="../form/editar_estudiante.php?id=<?php echo $data['id_est']; ?>"  type="button" data-toggle="tooltip" title="" class="btn btn-link btn-primary " data-original-title="Editar">
																<i class="fa fa-edit"></i>
														  </a>
														  	<button onclick="del_estudiante(<?php echo $data['id_est']; ?>)" type="button" data-toggle="tooltip" title="" class="btn btn-link btn-danger " data-original-title="Eliminar">
																<i class="fa  fa-trash"></i>
															</button>
															
														</div>
													</td>
													<?php } ?>
												</tr>
												
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
	<!-- ===== MODAL BONITO OSCURO (sin SweetAlert) ===== -->
<div id="deleteModal" class="delete-modal-backdrop" style="display: none;">
    <div class="delete-modal">
        <div class="delete-modal-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="15" y1="9" x2="9" y2="15"></line>
                <line x1="9" y1="9" x2="15" y2="15"></line>
            </svg>
        </div>
        <h3>¿Estás seguro?</h3>
        <p id="deleteModalText">Este elemento será eliminado permanentemente.</p>
        <div class="delete-modal-buttons">
            <button type="button" class="btn-cancel" onclick="cerrarDeleteModal()">Cancelar</button>
            <button type="button" class="btn-delete" id="confirmarEliminar">
                <span class="texto">Confirmar</span>
                
            </button>
        </div>
    </div>
</div>

  	





 <?php include '../templates/footer.php' ?>           