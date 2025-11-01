<?php
include('../../app/config.php');
include('../../admin/layout/parte1.php');
include('../../app/controllers/usuarios/listado_de_usuarios.php');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <div class="content">
    <div class="container">
      <div class="row ">
        <h1>Listado de Usuarios</h1>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div class="card card-outline card-primary">
            <div class="card-header">
              <h3 class="card-title">Usuarios Registrados</h3>
              <div class="card-tools">
                <a href="create.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Crear nuevo usuario</a>
              </div>
            </div>
            <div class="card-body">
              <table id="example1" class="table table-striped table-sm">
                <thead>
                  <tr>
                    <th>Nro</th>
                    <th>NOMBRE DEL USUARIO</th>
                    <th>ROL</th>
                    <th>EMAIL</th>
                    <th>FECHA CREACION</th>
                    <th>ESTADO</th>
                    <th>ACCIONES</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $contador = 0;
                  foreach ($usuarios as $u) {
                    $contador++;
                    $id = (int)$u['id_usuario'];
                    ?>
                    <tr>
                      <td style="text-align:center;"><?= $contador; ?></td>
                      <td><?= htmlspecialchars($u['nomb_usua']); ?></td>
                      <td><?= htmlspecialchars($u['carg_usua']); ?></td>
                      <td><?= htmlspecialchars($u['emai_usua']); ?></td>
                      <td><?= htmlspecialchars($u['fyh_creacion'] ?? ''); ?></td>
                      <td style="text-align:center;"><?= ($u['esta_usua'] == '1') ? '1' : '0'; ?></td>
                      <td style="text-align:center;">
                        <div class="btn-group" role="group">
                          <a href="show.php?id=<?= $id; ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                          <a href="edit.php?id=<?= $id; ?>" class="btn btn-success btn-sm"><i class="fas fa-pencil-alt"></i></a>
                          <a href="delete.php?id=<?= $id; ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                        </div>
                      </td>
                    </tr>
                    <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('../../admin/layout/parte2.php'); ?>

<script>
  $(function () {
    $("#example1").DataTable({
      responsive: true, lengthChange: false, autoWidth: false,
      dom: '<"row"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6"f>>rtip',
      buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"],
      language: {
        search: "Buscar:",
        zeroRecords: "No se encontraron registros",
        info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
        infoEmpty: "Mostrando 0 a 0 de 0 registros",
        infoFiltered: "(filtrado de _MAX_ registros totales)",
        paginate: { first: "Primero", last: "Último", next: "Siguiente", previous: "Anterior" }
      }
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>