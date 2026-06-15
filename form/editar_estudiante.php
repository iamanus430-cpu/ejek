<?php include '../templates/header.php'?>
 <?php
       
            $id=$_REQUEST['id'];
            $acceso = new modelo ();
            $datos = $acceso->obtener_estudianteID($id);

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
								<a href="#">Estudiante</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Editar Estudiante</div>
								</div>
								<div class="card-body">
									<form  action="../controlador/editar_estudiante.php" method="Post">
									<div class="row">
										
										<div class="col-md-6 col-lg-4">
											
											<div class="form-group">
												<label for="email2">Nombre </label>
												 <input type="hidden" name="id" value="<?php echo $id ?>">
												<input type="text" class="form-control" id="nombre"  value="<?php echo $resp['nombre']; ?>" name="nombre" placeholder="Escriba su Nombre"required>
												
											</div>	
											<div class="form-group">
												<label for="email2">Apellidos</label>
												<input type="text" class="form-control" id="apellidos" value="<?php echo $resp['apellidos']; ?>" name="apellidos" placeholder="Escriba sus Apellidos"required>
												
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
													<?php foreach ($val as $data) { ?>
                                                    <option <?php if($resp['id_grupo']==$data['id_grupo']){?>selected="true"<?php }?>value="<?php echo $data['id_grupo'] ?>">
                                                        <?php echo $data['nombre_grupo'] ?></option>
                                                <?php } ?>
												</select>
											</div>		
                                           
											
										
										</div>
										<div class="col-md-6 col-lg-4">
											 <div class="form-group">
												<label for="exampleFormControlSelect1">Sexo</label>
												<select class="form-control" name="sexo"  id="sexo"required  >
													
													<option value="M">Masculino</option>
													<option value="F">Femenino</option>													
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
			 <?php
            }
        
        
      
       
        
        ?>


 <?php include '../templates/footer.php' ?>   