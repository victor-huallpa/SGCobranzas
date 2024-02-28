$(document).ready(function(){
    var funcion;
    verificarS();
    function verificarS(){
        funcion = 'verficar_sesion';
        $.post('controllers/usuarioController.php',{funcion}, (response)=>{
            console.log(response);
            if(response != ''){
                let sesion = JSON.parse(response);
                $('#nav_login').hide();
                $('#usuario_nav').text(sesion.user + ' #' + sesion.id);
                $('#avatar_nav').attr('src','resources/img/'+sesion.avatar);
                $('#avatar_menu').attr('src','resources/img/'+sesion.avatar);
                $('#nav_register').hide();
                $('#usuario_menu').text(sesion.user);
           }else{
                $('#nav_usuario').hide();
            }
        })
    }
});
