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
								<a href="#">Estudiante</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Nuevo Estudiante</div>
								</div>
								<div class="card-body">
									<form  action="../controlador/insert_estudiante.php" method="Post">
									<div class="row">
										
										<div class="col-md-6 col-lg-4">
											
											<div class="form-group">
												<label for="email2">Nombre </label>
												<input type="text" class="form-control" id="nombre" name="nombre" placeholder="Escriba su Nombre" required>
												
											</div>	
											<div class="form-group">
												<label for="email2">Apellidos</label>
												<input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Escriba sus Apellidos" required>
												
											</div>
                                            
																																																																					
										</div>
										<div class="col-md-6 col-lg-4">				
										    <div class="form-group">
												<label for="exampleFormControlSelect1">Grupo</label>
												 <?php
                                              
                                              $obj = new modelo();
                                               $val = $obj->Obtener_grupo();
                                               ?>
												<select class="form-control"  name="grupo" id="grupo" required>
													<option>Seleccione un grupo</option>
													 <?php foreach ($val as $data) { ?>
                                                <option value="<?php echo $data['id_grupo'] ?>"><?php echo $data['nombre_grupo'] ?></option> <?php } ?>
												</select>
											</div>		
                                           
											
										
										</div>
										<div class="col-md-6 col-lg-4">
											 <div class="form-group">
												<label for="exampleFormControlSelect1">Sexo</label>
												<select class="form-control" name="sexo" id="sexo"required  >
													
													<option>Masculino</option>
													<option>Femenino</option>													
												</select>
											</div>																																													
										</div>
									 
									</div>
									
								</div>
								<div class="card-action">
									<button class="btn btn-success btn-round">Guardar</button>
									<a class="btn btn-danger btn-round" href="../vistas/estudiantes.php">Cancel</a>
								</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
			


 <?php include '../templates/footer.php' ?>   