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
        <h1>Detalles del rol</h1>
      </div>
      <div class="row">
        <div class="col-md-10">
          <div class="card card-outline card-primary">
            <div class="card-header">
              <h3 class="card-title">Información del rol</h3>
              <div class="card-tools">
                <a href="index.php" class="btn btn-primary"><i class="fas fa-list"></i> Volver al listado</a>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>ID del rol</label>
                    <p><?= (int)$rol['id_rol']; ?></p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Estado</label>
                    <p><?= ($rol['esta_rol'] == '1') ? 'Activo' : 'Inactivo'; ?></p>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Nombre del rol</label>
                    <p><?= htmlspecialchars($rol['nomb_rol']); ?></p>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Fecha de creación</label>
                    <p><?= htmlspecialchars($rol['fyh_creacion']); ?></p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Última actualización</label>
                    <p><?= htmlspecialchars($rol['fyh_actualizacion'] ?? ''); ?></p>
                  </div>
                </div>
              </div>
            </div>
            <!-- /.card-body -->
            <div class="card-footer">
              <a href="edit.php?id=<?= (int)$rol['id_rol']; ?>" class="btn btn-success"><i class="fas fa-pencil-alt"></i> Editar</a>
              <a href="delete.php?id=<?= (int)$rol['id_rol']; ?>" class="btn btn-danger"><i class="fas fa-trash"></i> Eliminar</a>
            </div>
          </div>
          <!-- /.card -->
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('../../admin/layout/parte2.php'); ?>