$(document).ready(function(){
	$('.btn-sideBar-SubMenu').on('click', function(e){
		e.preventDefault();
		var SubMenu=$(this).next('ul');
		var iconBtn=$(this).children('.zmdi-caret-down');
		if(SubMenu.hasClass('show-sideBar-SubMenu')){
			iconBtn.removeClass('zmdi-hc-rotate-180');
			SubMenu.removeClass('show-sideBar-SubMenu');
		}else{
			iconBtn.addClass('zmdi-hc-rotate-180');
			SubMenu.addClass('show-sideBar-SubMenu');
		}
	});
	$('.btn-exit-system').on('click', function(e){
		e.preventDefault();
		swal({
			title: 'Estas Seguro?',
			text: "La sesión actual se cerrará.",
			type: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#03A9F4',
			cancelButtonColor: '#F44336',
			confirmButtonText: '<i class="zmdi zmdi-run"></i> Si, Salir!',
			cancelButtonText: '<i class="zmdi zmdi-close-circle"></i> No, Cancelar!'
		}).then(function () {
			window.location.href="../src/controller/closeSession.php?accion=salir";
		});
	});
	$('.btn-deleteu-system').on('click', function(e){
		e.preventDefault();
		swal({
			title: 'Estas Seguro?',
			text: "Los datos se eliminaran.",
			type: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#03A9F4',
			cancelButtonColor: '#F44336',
			confirmButtonText: '<i class="zmdi zmdi-delete"></i> Si, Borrar!',
			cancelButtonText: '<i class="zmdi zmdi-close-circle"></i> No, Cancelar!'
		}).then(function () {
			window.location.href="client-list.html";
		});
	});
	$('.btn-delete-system').on('click', function(e){
		e.preventDefault();
		swal({
			title: 'Estas Seguro?',
			text: "Los datos se eliminaran.",
			type: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#03A9F4',
			cancelButtonColor: '#F44336',
			confirmButtonText: '<i class="zmdi zmdi-delete"></i> Si, Borrar!',
			cancelButtonText: '<i class="zmdi zmdi-close-circle"></i> No, Cancelar!'
		}).then(function () {
			window.location.href="company-list.html";
		});
	});
	$('.btn-menu-dashboard').on('click', function(e){
		e.preventDefault();
		var body=$('.dashboard-contentPage');
		var sidebar=$('.dashboard-sideBar');
		if(sidebar.css('pointer-events')=='none'){
			body.removeClass('no-paddin-left');
			sidebar.removeClass('hide-sidebar').addClass('show-sidebar');
		}else{
			body.addClass('no-paddin-left');
			sidebar.addClass('hide-sidebar').removeClass('show-sidebar');
		}
	});
	$('#lista').DataTable({
        "paging": true, // Habilitar paginación
        "lengthChange": true, // Ocultar selector de cantidad de filas por página
        "searching": true, // Habilitar búsqueda
        "ordering": true, // Habilitar ordenamiento
        "info": true, // Mostrar información de la tabla
        "autoWidth": true, // Ajustar automáticamente el ancho de las columnas
		"pagingType": "full_numbers",
		"lengthMenu": [5, 10, 25, 50],
		"language": {
			"search": "Buscar:",
			"lengthMenu": "Mostrar _MENU_ OC por página",
			"info": "Mostrando página _PAGE_ de _PAGES_",
			"infoEmpty": "No hay registros disponibles",
			"infoFiltered": "(filtrado de _MAX_ registros totales)",
			"paginate": {
				"first": "Primero",
				"last": "Último",
				"next": "Siguiente",
				"previous": "Anterior"
			}
		}
    });
	$('#rpcompromiso').DataTable({
        "paging": true, // Habilitar paginación
        "lengthChange": true, // Ocultar selector de cantidad de filas por página
        "searching": false, // Habilitar búsqueda
        "ordering": true, // Habilitar ordenamiento
        "info": false, // Mostrar información de la tabla
        "autoWidth": true, // Ajustar automáticamente el ancho de las columnas
		"lengthMenu": [3, 5, 10],
		"language": {
			"search": "Buscar:",
			"lengthMenu": "Mostrar _MENU_ OC por página",
			"info": "Mostrando página _PAGE_ de _PAGES_",
			"infoEmpty": "No hay registros disponibles",
			"infoFiltered": "(filtrado de _MAX_ registros totales)",
			"paginate": {
				"next": "Siguiente",
				"previous": "Anterior"
			}
		}
    });
	$('#rpdevengado').DataTable({
        "paging": true, // Habilitar paginación
        "lengthChange": true, // Ocultar selector de cantidad de filas por página
        "searching": false, // Habilitar búsqueda
        "ordering": true, // Habilitar ordenamiento
        "info": false, // Mostrar información de la tabla
        "autoWidth": true, // Ajustar automáticamente el ancho de las columnas
		"lengthMenu": [5], 
		"language": {
			"search": "Buscar:",
			"lengthMenu": "Mostrar _MENU_ OC por página",
			"info": "Mostrando página _PAGE_ de _PAGES_",
			"infoEmpty": "No hay registros disponibles",
			"infoFiltered": "(filtrado de _MAX_ registros totales)",
			"paginate": {
				"next": "Siguiente",
				"previous": "Anterior"
			}
		}
    });
	$('#rpgirado').DataTable({
        "paging": true, // Habilitar paginación
        "lengthChange": true, // Ocultar selector de cantidad de filas por página
        "searching": false, // Habilitar búsqueda
        "ordering": true, // Habilitar ordenamiento
        "info": false, // Mostrar información de la tabla
        "autoWidth": true, // Ajustar automáticamente el ancho de las columnas
		"lengthMenu": [3, 5, 10],
		"language": {
			"search": "Buscar:",
			"lengthMenu": "Mostrar _MENU_ OC por página",
			"info": "Mostrando página _PAGE_ de _PAGES_",
			"infoEmpty": "No hay registros disponibles",
			"infoFiltered": "(filtrado de _MAX_ registros totales)",
			"paginate": {
				"next": "Siguiente",
				"previous": "Anterior"
			}
		}
    });
});
(function($){
    $(window).on("load",function(){
        $(".dashboard-sideBar-ct").mCustomScrollbar({
			theme:"light-thin",
			scrollbarPosition: "inside",
			autoHideScrollbar: true,
			scrollButtons: {enable: true}
        });
        $(".dashboard-contentPage, .Notifications-body").mCustomScrollbar({
			theme:"dark-thin",
			scrollbarPosition: "inside",
			autoHideScrollbar: true,
			scrollButtons: {enable: true}
        });
    });
})(jQuery);
