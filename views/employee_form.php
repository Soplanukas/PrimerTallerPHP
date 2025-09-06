<h2>Formulario Empleado</h2>

<form action="/PrimerTallerPHP/public/?action=submit" method="post" enctype="multipart/form-data" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input class="form-control" name="name" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Departamento</label>
    <input class="form-control" name="department">
  </div>
  <div class="col-md-6">
    <label class="form-label">Salario bruto</label>
    <input type="number" step="0.01" name="salary" class="form-control" required>
  </div>

  <hr class="my-3">
  <h5>Ejemplo interés compuesto (opcional)</h5>
  <div class="col-md-4">
    <label class="form-label">Principal</label>
    <input type="number" step="0.01" name="principal" class="form-control" value="1000">
  </div>
  <div class="col-md-4">
    <label class="form-label">Tasa anual (ej. 0.05)</label>
    <input type="text" name="rate" class="form-control" value="0.05">
  </div>
  <div class="col-md-4">
    <label class="form-label">Periodos</label>
    <input type="number" name="periods" class="form-control" value="1">
  </div>

  <div class="col-12">
    <label class="form-label">Foto (opcional)</label>
    <input type="file" name="photo" class="form-control">
  </div>

  <div class="col-12">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="generate_pdf" value="1" id="genpdf">
      <label class="form-check-label" for="genpdf">Generar PDF</label>
    </div>
  </div>

  <div class="col-12">
    <button class="btn btn-primary">Enviar</button>
  </div>
</form>

<?php require __DIR__ . '/footer.php'; ?>