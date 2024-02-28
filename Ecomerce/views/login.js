$(document).ready(function(){
    var funcion;
    verificarS();
    function verificarS(){
        funcion = 'verficar_sesion';
        $.post('../controllers/usuarioController.php',{funcion}, (response)=>{
            if(response != ''){
                location.href = '../index.php';
            }

        })
    }
    $('#form-login').submit((e) => {
        funcion = 'login';
        let user = $('#user').val();
        let pass = $('#pass').val();
        $.post('../controllers/usuarioController.php', {user, pass, funcion}, (response) =>{
            if(response == 'logeado'){
                toastr.success('"logeado !');
                location.href = '../index.php';
            }else{
                toastr.error("*usuario o contraseña incorectas.");
            }
        })
        e.preventDefault();
    });
});
