<?php require_once '../include/antiIntruccion_and_Testin.php'; ?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
		<title>GYM-Sena</title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php require_once 'head.php'; ?> 		
	</head>
	<body class="bg-light">		
		<?php require_once 'hederMenu.php'; ?> 
		<!-- ================= INICIO CONTENIDO DE CADA PAGINA ================= -->
			<main class="col p-4 min-vh-100">
				<h1 class="h3">FORMULARIO DE RUTINAS</h1>

			<!--inicio de botones!-->

				<div class="card shadow-sm mt-4">
					<div class="card-body">
						<div class="row g-2 align-items-end">
							<div class="col-md-8">
								<label for="txtArea" class="form-label">Nombre de la rutina</label>
								<!-- stopPropagation permite escribir aunque el body tenga onkeydown="return false" -->
								<input type="text" class="form-control" id="txtArea" name="txtArea"
									   placeholder="Escriba el nombre de la rutina">
							</div>
							<div class="col-md-4 d-grid">
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRutinas">
									Añadir Rutina
								</button>

								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRutinas">
									Buscar
								</button>
							</div>
						</div>
					</div>
				</div>

			<!--fin de botones!-->

			<!--   inicio de modal crear rutina --> 				
			<div class="modal fade" id="modalRutinas" tabindex="-1" aria-labelledby="modalAreaLabel" aria-hidden="true">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title" id="modalAreaLabel">Creacion de Rutinas</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
							</div>
							<div class="modal-body">	
								<div class="mb-3">
									<labelfor="recipient-name" class="col-form-label">Entrenador</label>
									<select id='idEntrenador' name='idEntrenador' class="form-control" title='' style='cursor:pointer;' >
											<option value='0' >Seleccione:</option>
											<option value='1' >Carlos</option>
											<option value='2' >Dayana</option>
											<option value='3' >Oscar</option>
									</select>
								</div>
								<div class="mb-3">
									<labelfor="recipient-name" class="col-form-label">Nombre de la rutina</label>
									<input type="text" id='nombresRutina' name='nombresRutina' class="form-control" title='' style='cursor:pointer;' placeholder='Ingrese el nombre de la rutina' >
								</div>
								<div class="mb-3">
									<labelfor="recipient-name" class="col-form-label">Nivel de la rutina</label>
									<select id='idNivel' name='idNivel' class="form-control" title='' style='cursor:pointer;' >
											<option value='0' >Seleccione:</option>
											<option value='4' >principiante</option>
											<option value='5' >intermedio</option>
											<option value='6' >Avanzado</option>
									</select>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
								<button type="button" class="btn btn-success" id="guardarBtnRutina">Guardar</button>
							</div>
						</div>
					</div>
				</div>
			<!--   cierre de modal crear rutina -->

			</main>
		<!-- ================= CIERRE CONTENIDO DE CADA PAGINA ================= -->
		<?php require_once 'fooderMenu.php'; ?> 
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
		<script src="../js/rutinas.js"></script>
		
	</body>
</html> 