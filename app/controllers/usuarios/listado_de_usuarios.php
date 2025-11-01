<?php
// Lista de usuarios activos con su rol
$sql_usuarios = "SELECT u.id_usuario, u.nomb_usua, u.emai_usua, u.carg_usua, u.fyh_creacion, u.esta_usua
                  FROM usuario u
                  WHERE u.esta_usua = '1'";
$query_usuarios = $pdo->prepare($sql_usuarios);
$query_usuarios->execute();
$usuarios = $query_usuarios->fetchAll(PDO::FETCH_ASSOC);
?>