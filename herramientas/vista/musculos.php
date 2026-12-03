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
				<h1 class="h3">FORMULARIO DE MÚSCULOS</h1>

			<!--inicio de botones!-->

				<div class="card shadow-sm mt-4">
					<div class="card-body">
						<div class="row g-2 align-items-end">
							<div class="col-md-8">
								<label for="txtBuscarMusculo" class="form-label">Nombre del músculo</label>
								<input type="text" class="form-control" id="txtBuscarMusculo" name="txtBuscarMusculo"
									   placeholder="Escriba el nombre del músculo">
							</div>
							<div class="col-md-4 d-grid">
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMusculos">
									Añadir Músculo
								</button>

								<button type="button" class="btn btn-primary" id="buscarBtnMusculo">
									Buscar
								</button>
							</div>
						</div>
					</div>
				</div>

			<!--fin de botones!-->

			<!--   inicio de modal crear músculo --> 				
			<div class="modal fade" id="modalMusculos" tabindex="-1" aria-labelledby="modalMusculoLabel" aria-hidden="true">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title" id="modalMusculoLabel">Creación de Músculos</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
							</div>
							<div class="modal-body">	
								<div class="mb-3">
									<label for="nombreMusculo" class="col-form-label">Nombre del músculo</label>
									<input type="text" id="nombreMusculo" name="nombreMusculo" class="form-control" maxlength="100" placeholder="Ingrese el nombre del músculo">
								</div>
								<div class="mb-3">
									<label for="idPartedelCuerpo" class="col-form-label">Parte del cuerpo a la que pertenece ese músculo</label>
									<select id="idPartedelCuerpo" name="idPartedelCuerpo" class="form-control" style="cursor:pointer;">
											<option value="0">Seleccione:</option>
											<option value="1">Abdomen</option>
											<option value="2">Piernas</option>
									</select>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
								<button type="button" class="btn btn-success" id="guardarBtnMusculo">Guardar</button>
							</div>
						</div>
					</div>
				</div>
			<!--   cierre de modal crear músculo -->

			</main>
		<!-- ================= CIERRE CONTENIDO DE CADA PAGINA ================= -->
		<?php require_once 'fooderMenu.php'; ?> 
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
		<script src="../js/musculos.js"></script>
		
	</body>
</html>
