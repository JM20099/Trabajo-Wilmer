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
			<h1 class="h3">FORMULARIO DE DEPENDENCIAS</h1>
			<div class="card shadow-sm mt-4">
				<div class="card-body">
					<div class="row g-2 align-items-end">
						<div class="col-md-8">
							<label for="txtDependenciaBuscar" class="form-label">Nombre de la dependencia</label>
							<input type="text" class="form-control" id="txtDependenciaBuscar" name="txtDependenciaBuscar" placeholder="Escriba el nombre de la dependencia">
						</div>
						<div class="col-md-4 d-grid">
							<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalDependencia">
								Añadir Dependencia
							</button>

							<button type="button" class="btn btn-primary" id="buscarBtnEjercicio">
								Buscar
							</button>
						</div>
					</div>
				</div>
			</div>

			<!--   inicio de modal crear dependencia --> 				
			<div class="modal fade" id="modalDependencia" tabindex="-1" aria-labelledby="modalDependenciaLabel" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modalDependenciaLabel">Creación de Dependencias</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
						</div>
						<div class="modal-body">
							<div class="mb-3">
								<label for="nombreDependencia" class="col-form-label">Nombre de la dependencia</label>
								<input type="text" id="nombreDependencia" name="nombreDependencia" class="form-control" maxlength="100" placeholder="Ingrese el nombre de la dependencia">
							</div>
							<div class="mb-3">
								<label for="idCentro" class="col-form-label">Centro</label>
								<select id="idCentro" name="idCentro" class="form-control" style="cursor:pointer;">
									<option value="0">Seleccione:</option> 
									<option value="1">Centro Agropecuario</option> 
								</select>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
							<button type="button" class="btn btn-success" id="guardarBtnDependencia">Guardar</button>
						</div>
					</div>
				</div>
			</div>
			<!--   cierre de modal crear dependencia -->
		</main>
		<!-- ================= CIERRE CONTENIDO DE CADA PAGINA ================= -->
		<?php require_once 'fooderMenu.php'; ?>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
		<script src="../js/dependencias.js"></script>
	</body>
</html>
