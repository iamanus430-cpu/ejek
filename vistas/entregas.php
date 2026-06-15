

<?php include '../templates/header.php'?>



			<div class="content">
				<div class="page-inner">
					<div class="page-header">
						<h4 class="page-title">Entregas</h4>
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
						 <div id="toast-container"></div>

						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="d-flex align-items-center">
										<a class="btn btn-primary btn-round" href="../form/formentregas.php" >
											<i class="fa fa-plus"></i>
											Entrega 
										</a>																				
									</div>
									<div class="card-head-row">
										
										<div class="card-tools">
																						
											<button type="button" data-toggle="tooltip" title="" class="btn btn-icon  btn-round btn-default" data-original-title="Imprimir"><i class="fa fa-print"></i></button>
											<button onclick="window.location='../exportar/entrega_excel.php'" type="button" data-toggle="tooltip" title="" class="btn btn-icon  btn-round btn-default" data-original-title="Excel"><i class="fas fa-file-excel"></i></button>
											<button onclick="window.location='../exportar/entrega_word.php'" type="button" data-toggle="tooltip" title="" class="btn btn-icon  btn-round btn-default" data-original-title="Pdf"><i class="far fa-file-pdf"></i></button>
											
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
													<th>Nombre</th>
													<th>Modulo</th>
													<th>Fecha Entrega</th>
													<th>Fecha Limite</th>
													<th>Estado</th>
													<th style="width: 10%">Acciones</th>
												</tr>
											</thead>
											<tbody>
												    <?php
                        
                                                       $obj = new modelo();
                                                        $val = $obj->obtener_entrega();
                                                        
														   $num = 1;
                                                          foreach ($val as $data) {  ?>
												   <tr>
													<td> <?php echo $num++; ?></td>
                                                    <td> <?php echo $data['nombre'] . ' ' . $data['apellidos']; ?></td>
													<td> <?php echo $data['modulo']; ?></td>
													<td> <?php echo $data['fecha_entrega']; ?></td>	
													<td> <?php echo $data['fecha_limite']; ?></td>
													<td style="color:<?= $data['color'];?>; font-weight: bold;" ><?=$data['estado'];?></td>	
																																					
													<td>
														<div class="dropdown ml-auto text-right">
														<div class="btn-link" data-toggle="dropdown">
															<svg width="54px" height="34px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#fafafaff" cx="5" cy="12" r="2"></circle><circle fill="#fcfcfcff" cx="12" cy="12" r="2"></circle><circle fill="#f3eeeeff" cx="19" cy="12" r="2"></circle></g></svg>
														</div>
														<div class="dropdown-menu dropdown-menu-right">
															<a class="btn btn-link btn-success" ><i class="far fa-check-circle"></i> Entregar</a>
															<a class="btn btn-link btn-secondary" href="#"><i class="fas fa-eye"></i> Visualizar</a>
															<a class="btn btn-link btn-primary" href="../form/editar_entregas.php?id=<?php echo $data['id_entrega']; ?>"><i class="fa  fa-edit"></i> Editar</a>
															<a class="btn btn-link btn-danger" onclick="del_entrega(<?php echo $data['id_entrega']; ?>)"><i class="fa  fa-trash"></i> Eliminar</a>
														</div>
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
 <!-- Mensaje bonito -->
   

   
  
 <?php include '../templates/footer.php' ?>           