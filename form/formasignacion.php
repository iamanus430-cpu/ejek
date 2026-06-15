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
								<a href="#">Producto</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Asignar Producto al Modulo</div>
								</div>
								<div class="card-body">
									<form  action="../controlador/insert_asignacion.php" method="Post">
									<div class="row">
										<div class="col-md-6 col-lg-4">
											 <?php
                                              
                                              $obj = new modelo();
                                               $val = $obj->obtener_producto();
                                               ?>
											 <div class="form-group">
												<label for="exampleFormControlSelect1">Productos</label>
												<select class="form-control" name="producto" id="exampleFormControlSelect1" required>
													
													 <?php foreach ($val as $data) { ?>
                                                <option value="<?php echo $data['id_producto'] ?>"><?php echo $data['nombre'] ?></option> <?php } ?>
												</select>
											</div>   
										                                     																																																										
										</div>
										<div class="col-md-6 col-lg-4">				
											<div class="form-group">
												<label for="email2">Cantidad</label>
												<input type="number" name="cantidad"class="form-control" id="email2" placeholder="Cantidad por estudiante"required>												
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
													
													 <?php foreach ($val as $data) { ?>
                                                <option value="<?php echo $data['id_modulo'] ?>"><?php echo $data['modulo'] ?></option> <?php } ?>
												</select>
											</div> 
											
											
										</div>
									</div>
									 

								</div>

								<div class="card-action">
								<button class="btn btn-success btn-round">Guardar</button>
									<a class="btn btn-danger btn-round" href="../vistas/producto.php">Cancel</a>
								</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
			


 <?php include '../templates/footer.php' ?>   