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
			<h1 class="h3">FORMULARIO DE TIPOS DE DOCUMENTO</h1>
			<div class="card shadow-sm mt-4">
				<div class="card-body">
					<div class="row g-2 align-items-end">
						<div class="col-md-8">
							<label for="txtTipoDocumentoBuscar" class="form-label">Nombre del tipo de documento</label>
							<input type="text" class="form-control" id="txtTipoDocumentoBuscar" name="txtTipoDocumentoBuscar" placeholder="Escriba el nombre del tipo de documento">
						</div>
						<div class="col-md-4 d-grid">
							<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTipoDocumento">
								Añadir Tipo de Documento
							</button>

							<button type="button" class="btn btn-primary" id="buscarBtnTipoDocumento">
								Buscar
							</button>
						</div>
					</div>
				</div>
			</div>

			<!--   inicio de modal crear tipo de documento --> 				
			<div class="modal fade" id="modalTipoDocumento" tabindex="-1" aria-labelledby="modalTipoDocumentoLabel" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modalTipoDocumentoLabel">Creación de Tipos de Documento</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
						</div>
						<div class="modal-body">
							<div class="mb-3">
								<label for="nombreTipoDocumento" class="col-form-label">Nombre del tipo de documento</label>
								<input type="text" id="nombreTipoDocumento" name="nombreTipoDocumento" class="form-control" maxlength="50" placeholder="Ingrese el nombre del tipo de documento">
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
							<button type="button" class="btn btn-success" id="guardarBtnTipoDocumento">Guardar</button>
						</div>
					</div>
				</div>
			</div>
			<!--   cierre de modal crear tipo de documento -->
		</main>
		<!-- ================= CIERRE CONTENIDO DE CADA PAGINA ================= -->
		<?php require_once 'fooderMenu.php'; ?>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
		<script src="../js/tiposDocumento.js"></script>
	</body>
</html>
