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
                <h1>Detalles del usuario</h1>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Información del usuario</h3>
                            
                            <div class="card-tools">
                                <a href="index.php" class="btn btn-primary"><i class="fas fa-list"></i> Volver al listado</a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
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
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Estado:</label>
                                        <p><?= ($usuario['esta_usua'] == '1') ? 'Activo' : 'Inactivo'; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <a href="edit.php?id=<?= $usuario['id_usuario']; ?>" class="btn btn-success"><i class="fas fa-edit"></i> Editar</a>
                            <a href="delete.php?id=<?= $usuario['id_usuario']; ?>" class="btn btn-danger"><i class="fas fa-trash"></i> Eliminar</a>
                        </div>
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