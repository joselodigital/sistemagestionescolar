<?php
include('../../app/config.php');
include('../../admin/layout/parte1.php');
include('../../app/controllers/roles/listado_de_roles.php');
?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content">
        <div class="container">
            <div class="row ">
                <h1>Listado de roles</h1>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Roles Registrados</h3>

                            <div class="card-tools">
                                <a href="create.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Crear nuevo rol</a>
                            </div>
                            <!-- /.card-tools -->
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Nro</th>
                                        <th>NOMBRE DEL ROL</th>
                                        <th>ACCIONES</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $contador_rol = 0;
                                    foreach ($roles as $role) {
                                        $id_rol = $role['id_rol'];
                                        $contador_rol = $contador_rol + 1;
                                        ?>
                                        <tr>
                                            <td style="text-align: center"><?= $contador_rol; ?></td>
                                            <td><?= $role['nomb_rol']; ?></td>
                                            <td style="text-align: center">
                                                <div class="btn-group" role="group" arial-label="Basic example">
                                                    <a href="show.php?id=<?= $id_rol; ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                                    <a href="edit.php?id=<?= $id_rol; ?>" class="btn btn-success btn-sm"><i class="fas fa-pencil-alt"></i></a>
                                                    <a href="delete.php?id=<?= $id_rol; ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>


            </div>
        </div>
    </div>
</div>

<style>
  .dt-buttons {
    margin-bottom: 10px;
    background-color: #6c757d;
    padding: 8px;
    border-radius: 4px;
  }
  .dt-button {
    padding: 5px 10px;
    margin-right: 5px;
    border-radius: 4px;
    background-color: #6c757d !important;
    border: none !important;
    color: white !important;
  }
  .dt-button:hover {
    background-color: #5a6268 !important;
  }
  #example1 {
    width: 100% !important;
  }
  .btn-info, .btn-success, .btn-danger {
    margin: 0 2px;
  }
  .btn-info i, .btn-success i, .btn-danger i {
    color: white;
  }
</style>

<?php
include('../../admin/layout/parte2.php');
?>

<script>
  $(document).ready(function () {
    $("#example1").DataTable({
      "responsive": true, 
      "lengthChange": false, 
      "autoWidth": false,
      "dom": '<"row"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6"f>>rtip',
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
      "language": {
        "search": "Buscar:",
        "zeroRecords": "No se encontraron registros",
        "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
        "infoEmpty": "Mostrando 0 a 0 de 0 registros",
        "infoFiltered": "(filtrado de _MAX_ registros totales)",
        "paginate": {
          "first": "Primero",
          "last": "Último",
          "next": "Siguiente",
          "previous": "Anterior"
        }
      }
    });
  });
</script>