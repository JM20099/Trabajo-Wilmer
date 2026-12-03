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
			<h1 class="h3">FORMULARIO DE MÁQUINAS</h1>
			<div class="card shadow-sm mt-4">
				<div class="card-body">
					<div class="row g-2 align-items-end">
						<div class="col-md-8">
							<label for="txtMaquinaBuscar" class="form-label">Nombre de la máquina</label>
							<input type="text" class="form-control" id="txtMaquinaBuscar" name="txtMaquinaBuscar" placeholder="Escriba el nombre de la máquina">
						</div>
						<div class="col-md-4 d-grid">
							<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMaquina">
								Añadir Máquina
							</button>

							<button type="button" class="btn btn-primary" id="buscarBtnMaquina">
								Buscar
							</button>
						</div>
					</div>
				</div>
			</div>

			<!--   inicio de modal crear máquina --> 				
			<div class="modal fade" id="modalMaquina" tabindex="-1" aria-labelledby="modalMaquinaLabel" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modalMaquinaLabel">Creación de Máquinas</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
						</div>
						<div class="modal-body">
							<div class="mb-3">
								<label for="nombreMaquina" class="col-form-label">Nombre de la máquina</label>
								<input type="text" id="nombreMaquina" name="nombreMaquina" class="form-control" maxlength="100" placeholder="Ingrese el nombre de la máquina">
							</div>
							<div class="mb-3">
								<label for="idEstado" class="col-form-label">Estado de la máquina</label>
								<select id="idEstado" name="idEstado" class="form-control" style="cursor:pointer;">
									<option value="0">Seleccione:</option> 
									<option value="1">Activa</option> 
									<option value="2">No activa</option> 
									<option value="3">Terminada</option> 
								</select>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
							<button type="button" class="btn btn-success" id="guardarBtnMaquina">Guardar</button>
						</div>
					</div>
				</div>
			</div>
			<!--   cierre de modal crear máquina -->
		</main>
		<!-- ================= CIERRE CONTENIDO DE CADA PAGINA ================= -->
		<?php require_once 'fooderMenu.php'; ?>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
		<script src="../js/maquinas.js"></script>
	</body>
</html>
