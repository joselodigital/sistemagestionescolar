<?php
include('../../app/config.php');
include('../../admin/layout/parte1.php');
include('../../app/controllers/usuarios/datos_del_usuario.php');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content">
        <div class="container">
            <div class="row ">
                <h1>Eliminar usuario</h1>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-danger">
                        <div class="card-header">
                            <h3 class="card-title">¿Está seguro de eliminar este usuario?</h3>
                            
                            <div class="card-tools">
                                <a href="index.php" class="btn btn-primary"><i class="fas fa-list"></i> Volver al listado</a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="alert alert-danger">
                                <p><strong>Atención:</strong> Esta acción no se puede deshacer.</p>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nombre:</label>
                                        <p><?= $usuario['nomb_usua']; ?></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email:</label>
                                        <p><?= $usuario['emai_usua']; ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Rol:</label>
                                        <p><?= $usuario['nomb_rol']; ?></p>
                                    </div>
                                </div>
                            </div>
            <form action="<?= APP_URL; ?>/app/controllers/usuarios/delete.php" method="post">
                <input type="hidden" name="id_usuario" value="<?= $usuario['id_usuario']; ?>">
                                <div class="row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Confirmar eliminación</button>
                                        <a href="index.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancelar</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include('../../admin/layout/parte2.php');
?>