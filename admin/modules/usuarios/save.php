<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
require_once '../../class/Usuario.php';

 $idUsuario = (isset($_REQUEST['idUsuario'])) ? $_REQUEST['idUsuario'] : null;
    
    if($idUsuario){        
        $usuario = Usuario::buscarPorId($idUsuario);        
    }else{
        $usuario = new Usuario();
    }

    //Request
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : null;
        $apellido = (isset($_POST['apellido'])) ? $_POST['apellido'] : null;
        $email = (isset($_POST['email'])) ? $_POST['email'] : null;
        $password = (isset($_POST['password'])) ? $_POST['password'] : null;
        $estatus = (isset($_POST['estatus'])) ? $_POST['estatus'] : null;
        $idRol = (isset($_POST['idRol'])) ? $_POST['idRol'] : null;

        
        $usuario->setNombre($nombre);
        /*$usuario->setApellido($apellido);
        $usuario->setEmail($email);
        $usuario->setPassword($password);
        $usuario->setEstatus($estatus);
        $usuario->setIdRol($idRol);
        $usuario->guardar();
        header('Location: index.php?cleared=1'); */
    }
include_once '../../assets/template/header.php';
    
?>


<!-- Main content -->
    <div class="content" id="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col">
          <a href="index.php" class="btn btn-warning">Regresar</a><br>

          <?php 
          if (isset($_REQUEST['idUsuario'])){

            $title = 'Editar';
          }else{
            $title = 'Registrar nuevo';
          }
          ?>

          <div  style="width:80%; margin-left:10%; background-color: white; padding:20px; border-radius:10px;">
            <h4 class="text-center"><?php echo $title ?> usuario</h4> <br>
            <form action="save.php" method="post" id="form">

            <div class="form-group">
            <input class="form-control" type="hidden" name="idUsuario" id="idUsuario" value="
<?php echo $usuario->getIdUsuario(); ?>">
            </div>

            <div class="form-group">
            <label for="nombre">Nombre</label>
            <input class="form-control" type="text" name="nombre" id="nombre" value="<?php echo $usuario->getNombre(); ?>" required>
            </div>

            <div class="form-group">
            <label for="apellido">Apellido</label>
            <input class="form-control" type="text" name="apellido" id="apellido" value="
<?php echo $usuario->getApellido(); ?>" required>
            </div>

            <div class="form-group">
            <label for="email">Email</label>
            <input class="form-control" type="email" name="email" id="email" value="
<?php echo $usuario->getEmail(); ?>" required>
            </div>
            
            <div class="form-group">
            <label for="password">Contraseña</label>
          
            <input class="form-control" type="password" name="password" id="password" value="
<?php echo $usuario->getPassword(); ?>"required>
               
             </div>
            
            
            <div class="form-group">
            <label for="estatus">Estatus</label>    
            <select class="form-control" name="estatus" id="estatus" required>
            <option value="">Selecciona una opción</option>
            <option  <?php if($usuario->getEstatus() == 1 ){echo "selected";}?> value="1">Activo</option>
            <option  <?php if($usuario->getEstatus() == 0 ){echo "selected";}?> value="0">Inactivo</option>
            </select>
            </div>
            
            <div class="form-group">
            <label for="idRol">Rol</label>
            <select class="form-control" name="idRol" id="rol" required>
            <option value="">Selecciona una opción</option>
            <option <?php if($usuario->getIdRol() ==1 ){echo "selected";}?> value="1">SuperAdmin</option>
            <option  <?php if($usuario->getIdRol() ==0 ){echo "selected";}?> value="0">Administrador</option>
           
            </select>
            </div>

            <div class="form-group">
            <input type="submit" class="btn btn-default btn-custom" value="Guardar información">
            </div>  
           
            </form>
            
            </div>
            

            </div>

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