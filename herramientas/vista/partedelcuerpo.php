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
				<h1 class="h3">FORMULARIO DE PARTES DEL CUERPO</h1>

			<!--inicio de botones!-->

				<div class="card shadow-sm mt-4">
					<div class="card-body">
						<div class="row g-2 align-items-end">
							<div class="col-md-8">
								<label for="txtBuscarParteCuerpo" class="form-label">Nombre de la parte del cuerpo</label>
								<input type="text" class="form-control" id="txtBuscarParteCuerpo" name="txtBuscarParteCuerpo"
									   placeholder="Escriba el nombre de la parte del cuerpo">
							</div>
							<div class="col-md-4 d-grid">
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPartesCuerpo">
									Añadir Parte del Cuerpo
								</button>

								<button type="button" class="btn btn-primary" id="buscarBtnParteCuerpo">
									Buscar
								</button>
							</div>
						</div>
					</div>
				</div>

			<!--fin de botones!-->

			<!--   inicio de modal crear parte del cuerpo --> 				
			<div class="modal fade" id="modalPartesCuerpo" tabindex="-1" aria-labelledby="modalParteCuerpoLabel" aria-hidden="true">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title" id="modalParteCuerpoLabel">Creación de Partes del Cuerpo</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
							</div>
							<div class="modal-body">	
								<div class="mb-3">
									<label for="nombreParteCuerpo" class="col-form-label">Nombre de la parte del cuerpo</label>
									<input type="text" id="nombreParteCuerpo" name="nombreParteCuerpo" class="form-control" maxlength="200" placeholder="Ingrese el nombre de la parte del cuerpo">
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
								<button type="button" class="btn btn-success" id="guardarBtnParteCuerpo">Guardar</button>
							</div>
						</div>
					</div>
				</div>
			<!--   cierre de modal crear parte del cuerpo -->

			</main>
		<!-- ================= CIERRE CONTENIDO DE CADA PAGINA ================= -->
		<?php require_once 'fooderMenu.php'; ?> 
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
		<script src="../js/partesCuerpo.js"></script>
		
	</body>
</html>
