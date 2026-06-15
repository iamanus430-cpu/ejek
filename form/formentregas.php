<?php include '../templates/header.php'?>


	
			<div class="content">
				<div class="page-inner">
					<div class="page-header">
						
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="#">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Formulario</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Entrega</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<form id="formmodulo" action="../controlador/insert_entrega.php" method="post">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Agregar Entrega</div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-md-6 col-lg-4">
											<div class="form-group">
												<label for="email2">Estudiante</label>
											 <?php
                                              
                                              $obj = new modelo();
                                               $val = $obj->obtener_estudiante();
                                               ?>
												<select class="form-control"  name="estudiante" id="grupo"required >
													<option>Seleccione un estudiante</option>
													 <?php foreach ($val as $data) { ?>
                                                <option value="<?php echo $data['id_est'] ?>"><?php echo $data['nombre'] . ' ' . $data['apellidos']; ?></option> <?php } ?>
												</select>
											</div>	  
											<div class="form-group">
												<label for="email2">Fecha de Limite</label>
												<input type="date"  name="limite"class="form-control" id="email2"required>												
											</div>                                             																																																										
									    </div>
										<div class="col-md-6 col-lg-4">
											 <?php
                                              
                                              $obj = new modelo();
                                               $val = $obj->obtener_modulo();
                                               ?>
											 <div class="form-group">
												<label for="exampleFormControlSelect1">Modulos</label>
												<select class="form-control"name="modulo"id="exampleFormControlSelect1"  required>
														<option>Seleccione un modulo</option>
													 <?php foreach ($val as $data) { ?>
                                                <option value="<?php echo $data['id_modulo'] ?>"><?php echo $data['modulo'] ?></option> <?php } ?>
												</select>
											</div> 				
											 <?php
                                              
                                              $obj = new modelo();
                                               $val = $obj->obtener_estado();
                                               ?>
											 <div class="form-group">
												<label for="exampleFormControlSelect1">Estado</label>
												<select class="form-control"name="estado"id="exampleFormControlSelect1"  required>
														<option>Seleccione un estado</option>
													 <?php foreach ($val as $data) { ?>
                                                <option value="<?php echo $data['id_estado'] ?>"><?php echo $data['estado'] ?></option> <?php } ?>
												</select>
											</div> 														
										</div>
										<div class="col-md-6 col-lg-4">				
											<div class="form-group">
												<label for="email2">Fecha de Entrega</label>
												<input type="date" name="entrega"class="form-control" id="email2"required>												
											</div>                                         
										</div>
									</div>
								</div>
								<div class="card-action">
									<button class="btn btn-success btn-round">Guardar</button>
									<a class="btn btn-danger btn-round" href="../vistas/entregas.php">Cancel</a>
								</div>
							</div>
						</form>
						</div>
					</div>
				</div>
			</div>
			
			


 <?php include '../templates/footer.php' ?>   