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
				<h1 class="h3">FORMULARIO DE EJERCICIOS</h1>

			<!--inicio de botones!-->

				<div class="card shadow-sm mt-4">
					<div class="card-body">
						<div class="row g-2 align-items-end">
							<div class="col-md-8">
								<label for="txtBuscarEjercicio" class="form-label">Nombre del ejercicio</label>
								<input type="text" class="form-control" id="txtBuscarEjercicio" name="txtBuscarEjercicio"
									   placeholder="Escriba el nombre del ejercicio">
							</div>
							<div class="col-md-4 d-grid">
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEjercicios">
									Añadir Ejercicio
								</button>

								<button type="button" class="btn btn-primary" id="buscarBtnEjercicio">
									Buscar
								</button>
							</div>
						</div>
					</div>
				</div>

			<!--fin de botones!-->

			<!--   inicio de modal crear ejercicio --> 				
			<div class="modal fade" id="modalEjercicios" tabindex="-1" aria-labelledby="modalEjercicioLabel" aria-hidden="true">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title" id="modalEjercicioLabel">Creación de Ejercicios</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
							</div>
							<div class="modal-body">	
								<div class="mb-3">
									<label for="nombreEjercicio" class="col-form-label">Nombre del ejercicio</label>
									<input type="text" id="nombreEjercicio" name="nombreEjercicio" class="form-control" maxlength="100" placeholder="Ingrese el nombre del ejercicio">
								</div>
								<div class="mb-3">
									<label for="descripcionEjercicio" class="col-form-label">Descripción del ejercicio</label>
									<input type="text" id="descripcionEjercicio" name="descripcionEjercicio" class="form-control" maxlength="200" placeholder="Ingrese la descripción del ejercicio">
								</div>
								<div class="mb-3">
									<label for="urlVideoEjercicio" class="col-form-label">URL de video del ejercicio</label>
									<input type="text" id="urlVideoEjercicio" name="urlVideoEjercicio" class="form-control" maxlength="300" placeholder="Ingrese la URL del video del ejercicio">
								</div>
								<div class="mb-3">
									<label for="idMusculo" class="col-form-label">Músculo que se entrena en el ejercicio</label>
									<select id="idMusculo" name="idMusculo" class="form-control" style="cursor:pointer;">
											<option value="0">Seleccione:</option>
											<option value="1">Pecho</option>
											<option value="2">Espalda</option>
									</select>
								</div>
								<div class="mb-3">
									<label for="idMaquina" class="col-form-label">Máquina que se usa para realizar el ejercicio</label>
									<select id="idMaquina" name="idMaquina" class="form-control" style="cursor:pointer;">
											<option value="0">Seleccione:</option>
											<option value="1">Máquina 1</option>
											<option value="2">Máquina 2</option>
									</select>
								</div>
								<div class="mb-3">
									<label for="seriesEjercicio" class="col-form-label">Series del ejercicio</label>
									<input type="number" id="seriesEjercicio" name="seriesEjercicio" class="form-control" min="1" placeholder="Ingrese las series del ejercicio">
								</div>
								<div class="mb-3">
									<label for="repeticionesEjercicio" class="col-form-label">Repeticiones del ejercicio</label>
									<input type="number" id="repeticionesEjercicio" name="repeticionesEjercicio" class="form-control" min="1" placeholder="Ingrese las repeticiones del ejercicio">
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
								<button type="button" class="btn btn-success" id="guardarBtnEjercicio">Guardar</button>
							</div>
						</div>
					</div>
				</div>
			<!--   cierre de modal crear ejercicio -->

			</main>
		<!-- ================= CIERRE CONTENIDO DE CADA PAGINA ================= -->
		<?php require_once 'fooderMenu.php'; ?> 
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
		<script src="../js/ejercicios.js"></script>
		
	</body>
</html>
