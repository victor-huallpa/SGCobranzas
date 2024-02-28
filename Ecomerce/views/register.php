<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register | Vech</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../resources/css/css/all.min.css">
  <!-- icheck bootstrap -->
  <!-- <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css"> -->
  <!-- Theme style -->
  <link rel="stylesheet" href="../resources/css/adminlte.min.css">
  <link rel="stylesheet" href="../resources/css/toastr.min.css">
</head>
<body class="hold-transition login-page">
<div class="mt-5">
  <div class="login-logo">
    <img src="../resources/img/user8-128x128.jpg" alt="logo" class="profile-user-img img-fluid img-circle">
    <a href="../index.php"><b>Vech</b>Vi</a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Registrarce</p>

      <form id="form_register">
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="username">User Name</label>
                        <input type="text" name="username" class="form-control" id="username" placeholder="ingrese user name">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="pass">password</label>
                        <input type="password" name="pass" class="form-control" id="pass" placeholder="ingrese password">
                    </div>
                    <div class="form-group">
                        <label for="nombres">nombres</label>
                        <input type="text" name="nombres" class="form-control" id="nombres" placeholder="ingrese sus nombress">
                    </div>
                    <div class="form-group">
                        <label for="dni">DNI</label>
                        <input type="text" name="dni" class="form-control" id="dni" placeholder="ingrese su dni">
                    </div>
                    <div class="form-group">
                        <label for="telefono">Telefono</label>
                        <input type="text" name="telefono" class="form-control" id="telefono" placeholder="ingrese telefono">
                    </div>
                </div>
            
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="pass_repeat">Pass repit</label>
                        <input type="password" name="pass_repeat" class="form-control" id="pass_repeat" placeholder="ingrese de nuevo el password">
                    </div>
                    <div class="form-group">
                        <label for="apellidos">apellidos</label>
                        <input type="text" name="apellidos" class="form-control" id="apellidos" placeholder="ingrese sus apellidos">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" name="email" class="form-control" id="email" placeholder="ingrese Email">
                    </div>
                </div>
                <div class="col-sm 12">
                    <div class="form-group mb-0">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="terms" class="custom-control-input" id="terms">
                            <label class="custom-control-label" for="terms">Estoy de acuerdo con los <a href="#">terminos de servicio</a>.</label>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card-body -->
            <div class="card-footer text-center">
                <button type="submit" class="btn btn-lg bg-gradient-primary ">Registrarme</button>
            </div>
        </form>


      <!-- /.social-auth-links -->


    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="../resources/js/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../resources/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../resources/js/adminlte.min.js"></script>
</body>
<script src="register.js"></script>
<script src="../resources/js/toastr.min.js"></script>

<script src="../resources/js/jquery.validate.min.js"></script>
<script src="../resources/js/additional-methods.min.js"></script>

</html>

