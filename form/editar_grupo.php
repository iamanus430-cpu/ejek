<?php include '../templates/header.php'?>
 <?php
       
            $id=$_REQUEST['id'];
            $acceso = new modelo ();
            $datos = $acceso->obtener_grupoID($id);

            foreach ($datos as $resp) {
          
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
								<a href="#">Grupo</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Nuevo Grupo</div>
								</div>
								<form action="../controlador/editar_grupo.php" method="post">
								<div class="card-body">
									<div class="row">
										<div class="col-md-6 col-lg-4">											                                       												
											<div class="form-group">
                                                 <input type="hidden" name="id" value="<?php echo $id ?>">
												<label for="grupo">Grupo</label>
												<input type="text" class="form-control"value="<?php echo $resp['nombre_grupo']; ?>" id="grupo" name="grupo" placeholder="Escriba un Grupo"required>
												
											</div>																																																											
										</div>
									</div>	
								        <div class="card-action">
									      <button class="btn btn-success btn-round">Guardar</button>
									       <a class="btn btn-danger btn-round" href="../vistas/grupo.php">Cancel</a>
								        </div>
							        </div>
						        </div>
								</form>
					        </div>
				        </div>
			</div>
			
<?php
            }
        
        
      
       
        
        ?>

 <?php include '../templates/footer.php' ?>   