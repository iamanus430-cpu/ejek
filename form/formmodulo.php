<?php include '../templates/header.php';
session_start();

?>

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
								<a href="#">Modulo</a>
							</li>
						</ul>
					</div>

					<div class="row">
					
						<div class="col-md-12">
							<form id="formmodulo" action="../controlador/insert_modulo.php" method="post">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Nuevo Modulo</div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-md-6 col-lg-4">											
											<div class="form-group">
												<label for="modulo">Modulo</label>
												<input type="text" class="form-control" id="modulo" name="modulo" placeholder="Nombre del modulo" required>
												
											</div>																																																											
										</div>
										
									</div>
								</div>
								<div class="card-action">
								<button class="btn btn-success btn-round" id="save" name="save">Guardar</button>
									<a class="btn btn-danger btn-round" href="../vistas/modulo.php">Cancel</a>
								</div>
							</div>
							</form>
						</div>
					</div>
				</div>
			</div>

 <?php include '../templates/footer.php' ?>   