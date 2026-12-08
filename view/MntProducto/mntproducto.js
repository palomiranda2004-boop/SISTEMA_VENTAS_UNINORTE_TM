// // function init(){

// // }

// $(document).ready(function(){

//     tabla = $('#producto_data').dataTable({

//         "aProcessing": true, // Activamos el procesamiento de datatables
//         "aServerSide": true, // Paginación y filtrado realizados por el servidor
//         dom: 'Bfrtip', // Definimos los elementos del control de tabla

//         buttons: [
//             'copyHtml5',
//             'excelHtml5',
//             'csvHtml5',
//             'pdfHtml5'
//         ],

//         "ajax": {
//             url: '../../controller/producto.php?op=listar',
//             type: "get",
//             dataType: "json",
//             error: function(e){
//                 console.log(e.responseText);
//             }
//         },

//         "bDestroy": true,
//         "responsive": true,
//         "bInfo": true,
//         "iDisplayLength": 10, //Por cada 10 registros hace una paginación

//         "order": [[ 0, "asc" ]],

//         "language": {
//             "sProcessing": "Procesando...",
//             "sLengthMenu": "Mostrar _MENU_ registros",
//             "sZeroRecords": "No se encontraron resultados",
//             "sEmptyTable": "Ningún dato disponible en esta tabla",
//             "sInfo": "Mostrando un total de _TOTAL_ registros",
//             "sInfoEmpty": "Mostrando un total de 0 registros",
//             "sInfoFiltered": "(Filtrado de un total de _MAX_ registros)",
//             "sInfoPostFix": "",
//             "sSearch": "Buscar:",
//             "sUrl": "",
//             "sInfoThousands": ",",
//             "sLoadingRecords": "Cargando...",
//             "oPaginate": {
//                 "sFirst": "Primero",
//                 "sLast": "Último",
//                 "sNext": "Siguiente",
//                 "sPrevious": "Anterior"
//             },
//             "oAria": {
//                 "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
//                 "sSortDescending": ": Activar para ordenar la columna de manera descendente"
//             }
//         }

//     }).DataTable();

// });


// $(document).on("click", "#btnNuevo", function(){
//     //alert("EVENTO DETECTADO EN EL BOTON");
//     $("#modalmantenimiento").modal("show");
// })

// function eliminar(prod_id){
//     // alert("FUNCION ELIMINAR ID: "+prod_id)
//     $.post("../../controller/producto.php?op=eliminar", {prod_id:prod_id}, function(data){

//     })

// }

// // init();


var tabla;

$(document).ready(function () {
    console.log("PRUEBA: mntproducto.js se está ejecutando");
    

    // Cargar tabla de productos
    tabla = $('#producto_data').DataTable({
       
        processing: true,
        serverSide: false,
        dom: 'Bfrtip',

        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ],

        ajax: {
            url: '../../controller/producto.php?op=listar',
            type: 'GET',
            dataType: 'json',
            error: function (e) {
                console.log(e.responseText);
                alert('No se pudieron cargar los productos.');
            }
        },

        destroy: true,
        responsive: true,
        info: true,
        pageLength: 10,
        order: [[0, 'asc']],

        language: {
            sProcessing: "Procesando...",
            sLengthMenu: "Mostrar _MENU_ registros",
            sZeroRecords: "No se encontraron resultados",
            sEmptyTable: "Ningún dato disponible en esta tabla",
            sInfo: "Mostrando un total de _TOTAL_ registros",
            sInfoEmpty: "Mostrando un total de 0 registros",
            sInfoFiltered: "(Filtrado de un total de _MAX_ registros)",
            sSearch: "Buscar:",
            sLoadingRecords: "Cargando...",
            oPaginate: {
                sFirst: "Primero",
                sLast: "Último",
                sNext: "Siguiente",
                sPrevious: "Anterior"
            }
        }
    });
        

    console.log("PRUEBA: DataTables inicializado correctamente");
    console.log("PRUEBA: terminó la inicialización de la tabla");

    // Abrir modal para nuevo producto

    // Abrir modal para nuevo producto
    $('#btnNuevo').on('click', function () {
        $('#formProducto')[0].reset();
        $('#prod_id').val('');
        $('#modalTitulo').text('Nuevo Producto');
        $('#modalmantenimiento').modal('show');
    });

    // Registrar o actualizar producto
    $('#formProducto').on('submit', function (e) {
        console.log("PRUEBA: evento submit conectado");
        e.preventDefault();

        var nombre = $('#prod_nom').val().trim();

        if (nombre === '') {
            alert('Ingrese el nombre del producto.');
            $('#prod_nom').focus();
            return;
        }

        $.ajax({
            url: '../../controller/producto.php?op=guardaryeditar',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',

            success: function (respuesta) {
                alert(respuesta.message);

                if (respuesta.success) {
                    $('#modalmantenimiento').modal('hide');
                    $('#formProducto')[0].reset();
                    $('#prod_id').val('');
                    tabla.ajax.reload(null, false);
                }
            },

            error: function (e) {
                console.log(e.responseText);
                alert('Ocurrió un error al guardar el producto.');
            }
        });
    });

});

// Consultar producto para editar
function editar(prod_id) {

    $.ajax({
        url: '../../controller/producto.php?op=mostrar',
        type: 'POST',
        data: { prod_id: prod_id },
        dataType: 'json',

        success: function (datos) {

            if (!datos || !datos.prod_id) {
                alert('No se encontró el producto.');
                return;
            }

            $('#formProducto')[0].reset();

            $('#prod_id').val(datos.prod_id);
            $('#prod_nom').val(datos.prod_nom);

            $('#modalTitulo').text('Editar Producto');
            $('#modalmantenimiento').modal('show');
        },

        error: function (e) {
            console.log(e.responseText);
            alert('No se pudo consultar el producto.');
        }
    });
}

// Eliminar producto
function eliminar(prod_id) {

    if (!confirm('¿Estás segura de eliminar este producto?')) {
        return;
    }

    $.ajax({
        url: '../../controller/producto.php?op=eliminar',
        type: 'POST',
        data: { prod_id: prod_id },
        dataType: 'json',

        success: function (respuesta) {
            alert(respuesta.message);

            if (respuesta.success) {
                tabla.ajax.reload(null, false);
            }
        },

        error: function (e) {
            console.log(e.responseText);
            alert('No se pudo eliminar el producto.');
        }
    });
}
