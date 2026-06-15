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
							<form id="formmodulo" action="../controlador/insert_producto.php" method="post">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Agregar Productos</div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-md-6 col-lg-4">
											<div class="form-group">
												<label for="email2">Producto</label>
												<input type="text" class="form-control" id="email2" name="producto" placeholder="Nombre del producto" required>
											</div>	                                           																																																										
									    </div>
									</div>
								</div>
								<div class="card-action">
									<button class="btn btn-success btn-round">Guardar</button>
									<a class="btn btn-danger btn-round" href="../vistas/producto.php">Cancel</a>
								</div>
							</div>
						</form>
						</div>
					</div>
				</div>
			</div>
			


 <?php include '../templates/footer.php' ?>   