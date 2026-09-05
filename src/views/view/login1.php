<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('inicio_sesion');
    session_start();
}
if(isset($_SESSION['mensaje'])){
	echo $_SESSION['mensaje'];
	unset($_SESSION['mensaje']);
}
?>
<div class="full-box login-container cover">
    <div class="login-container">
        <label for="" class="textoindex">
            <img src="./resources/assets/img/perusisw.png" alt="Logo" class=""> <br>
            <strong>SISTEMA DE GESTION DE COBRANZAS</strong>
        </label>
    </div>	
    <form action="../src/controller/Clogin.php" method="POST" class="logInForm">
        <p class="text-center text-muted"><i class="zmdi zmdi-account-circle zmdi-hc-5x"></i></p>
        <p class="text-center text-muted text-uppercase">Inicia sesión con tu cuenta</p>
        <div class="form-group label-floating">
            <label class="control-label" for="UserName">Usuario   
            <?php
                if (isset($_SESSION['mensajeU'])) {
                    echo htmlspecialchars($_SESSION['mensajeU']);
                    unset($_SESSION['mensajeU']);
                }
            ?>
            </label>
            <input name="usuario" class="form-control" id="UserName" type="text"
                value="<?php if(isset($_SESSION['old_user'])):
                    echo htmlspecialchars($_SESSION['old_user']);
                endif; ?>">
            <p class="help-block">Escribe tú nombre de usuario</p>
        </div>
        <div class="form-group label-floating">
            <label class="control-label" for="UserPass">Contraseña
            <?php
                if (isset($_SESSION['mensajeC'])) {
                    echo htmlspecialchars($_SESSION['mensajeC']);
                    unset($_SESSION['mensajeC']);
                } 
            ?>
            </label>
            <input name="passU" class="form-control" id="UserPass" type="password" 
            value="<?php if (isset($_SESSION['old_pass'])):
                    echo htmlspecialchars($_SESSION['old_pass']);
            endif; ?>">
            <p class="help-block">Escribe tú contraseña</p>
        </div>
        <div class="form-group text-center">
            <input type="submit" name="btnIniciar" value="Iniciar sesión" class="btn btn-info" style="color: #FFF;">
        </div>
    </form>
</div>
<?php 
unset($_SESSION['old_pass']);
unset($_SESSION['old_user']);
?>
