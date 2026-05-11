<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
include_once ('../../assets/template/header.php');
require_once ('../../class/Usuario.php');
$usuario = Usuario::recuperarTodos();
?>
<!-- Main content -->
    <div class="content" id="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col">
            <h3 class="text-center">Administrar acceso a usuarios</h3>
            
         
         
            <a href="new.php" class="btn btn-default btn-custom" ><i class="fas fa-plus"></i> Nuevo Usuario</a><br><br>
         
         
            <?php  if (count($usuario) > 0): ?>
            <table class="table table-bordered"  id="table-data">
  <thead class="thead-dark">
    <tr>
      <th scope="col">Nombre</th>
      <th scope="col">Apellido</th>
      <th scope="col">Email</th>
      <th scope="col">Estatus</th>
      <th scope="col">Rol</th>
      <th scope="col">Editar</th>
      <th scope="col">Eliminar</th>
      
    </tr>
  </thead>
  <tbody>
  <?php foreach ($usuario as $item): 
      
    ?>

    <tr>
     
      <td><?php echo $item[1] ?></td>
      <td><?php echo $item[2] ?></td>
      <td><?php echo $item[3]?></td>
     
      <td><?php if ($item[5]==0) {
        echo"Inactivo";
        }else{ echo"Activo";
      } ?></td>
      <td><?php 
      if($item[6]==1) {
        echo "SuperAdmin";
      }else{
        echo "Admin";
      }
      ?></td>
      <td class="text-center"><a href="save.php?idUsuario=<?php echo $item[0];?>" class="btn btn-warning far fa-edit"></a></td>
      <td class="text-center"><a href="delete.php?idUsuario=<?php echo $item[0];?>" onclick="return swalConfirm(event, 'Eliminar usuario', 'Esta accion no se puede deshacer')" class="btn btn-danger far fa-trash-alt"></a></td> 

    </tr>
  <?php 

endforeach; ?>
  </tbody>
</table> <br>
<?php else: ?>
            <p class="alert alert-info"> No hay usuarios registrados </p>
        <?php endif; ?>
            
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php
include_once '../../assets/template/footer.php';
?>