<?php
$sql_roles = "select * from rol where esta_rol='1'";
//ING EDWIN IVAN FARRO PACIFICO
$query_roles = $pdo->prepare($sql_roles);
$query_roles->execute();
$roles = $query_roles->fetchAll(PDO::FETCH_ASSOC);
?>