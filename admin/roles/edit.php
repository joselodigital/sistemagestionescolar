<?php
include('../../app/config.php');
include('../../admin/layout/parte1.php');
include('../../app/controllers/roles/datos_del_rol.php');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <div class="content">
    <div class="container">
      <div class="row ">
        <h1>Editar rol</h1>
      </div>

      <div class="row">
        <div class="col-md-8">
          <div class="card card-outline card-primary">
            <div class="card-header">
              <h3 class="card-title">Actualizar datos del rol</h3>
              <div class="card-tools">
                <a href="index.php" class="btn btn-secondary"><i class="fas fa-list"></i> Volver al listado</a>
              </div>
            </div>
            <div class="card-body">
              <form action="<?= APP_URL; ?>/app/controllers/roles/actualizar.php" method="post">
                <input type="hidden" name="id_rol" value="<?= $rol['id_rol']; ?>">
                <div class="form-group">
                  <label for="txtnomb_rol">Nombre del rol</label>
                  <input type="text" class="form-control" id="txtnomb_rol" name="txtnomb_rol" required value="<?= htmlspecialchars($rol['nomb_rol']); ?>">
                </div>
                <div class="form-group">
                  <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button>
                  <a href="index.php" class="btn btn-danger"><i class="fas fa-times"></i> Cancelar</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('../../admin/layout/parte2.php'); ?>