<?php
include('../../app/config.php');
include('../../admin/layout/parte1.php');
include('../../app/controllers/usuarios/datos_del_usuario.php');
include('../../app/controllers/roles/listado_de_roles.php');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content">
        <div class="container">
            <div class="row ">
                <h1>Editar usuario</h1>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Datos del usuario</h3>
                            
                            <div class="card-tools">
                                <a href="index.php" class="btn btn-primary"><i class="fas fa-list"></i> Volver al listado</a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="<?= APP_URL; ?>/app/controllers/usuarios/update.php" method="post">
                                <input type="hidden" name="id_usuario" value="<?= $usuario['id_usuario']; ?>">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Nombre:</label>
                                            <input type="text" name="nombre" class="form-control" value="<?= $usuario['nomb_usua']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Email:</label>
                                            <input type="email" name="email" class="form-control" value="<?= $usuario['emai_usua']; ?>" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Rol:</label>
                                            <select name="rol" class="form-control" required>
                                                <?php
                                                foreach ($roles as $rol) {
                                                    $selected = ($rol['nomb_rol'] == $usuario['nomb_rol']) ? 'selected' : '';
                                                    echo "<option value='".$rol['nomb_rol']."' ".$selected.">".$rol['nomb_rol']."</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Contraseña (dejar en blanco para mantener la actual):</label>
                                            <input type="password" name="password" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Guardar cambios</button>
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