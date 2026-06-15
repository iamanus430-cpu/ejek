

// Variable global para guardar la función que se ejecutará al confirmar
let callbackConfirmar = null;

function confirmarDark(message, callback) {
    // Ponemos el mensaje bonito (admite HTML)
    document.getElementById('deleteModalText').innerHTML = message;
    
    // Guardamos la función que queremos ejecutar al confirmar
    callbackConfirmar = callback;
    
    // Mostramos el modal
    document.getElementById('deleteModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function cerrarDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
    document.body.style.overflow = 'auto';
    callbackConfirmar = null;
}

// Cuando pulsen "Confirmar"
document.getElementById('confirmarEliminar').addEventListener('click', function() {
    const btn = this;
    const texto = btn.querySelector('.texto');
    const loader = btn.querySelector('.loader');


    // Ejecutamos la función que nos pasaron (en caso la redirección)
    if (typeof callbackConfirmar === 'function') {
        callbackConfirmar();
    }
});

// Cerrar con Escape o clic fuera del modal
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) cerrarDeleteModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cerrarDeleteModal();
});


/*
function confirmarSweet(message,callback){
    swal({
       
        title: 'Estas seguro',
        text: message,
        icon: 'warning',
        buttons:{
             confirm:{
                 text: 'Confirmar',
                className:'btn btn-success'
            },
            cancel:{
                visible: true,
                text: 'Cancelar',
                className:'btn btn-danger'
            }
           
        }
        
    }).then((confirmed)=>{
        if (confirmed && typeof callback ==='function') {
            callback();
        }
    });
}*/
function del_modulo(id_modulo) {
    confirmarDark('Estas seguro de eliminar este modulo',function(){
        window.location = '../controlador/del_modulo.php?id=' + id_modulo;
    });
        
    
}	
function del_grupo(id_grupo) {
    confirmarDark('Estas seguro de eliminar este grupo',function(){
        window.location = '../controlador/del_grupo.php?id=' + id_grupo;
    });
        
    
}
function del_estudiante(id_est) {
    confirmarDark('Estas seguro de eliminar este estudiante',function(){
        window.location = '../controlador/del_estudiante.php?id=' + id_est;
    });
        
    
}
function del_asig(id_asignacion) {
    confirmarDark('Estas seguro de eliminar la asignacion',function(){
        window.location = '../controlador/del_asignacion.php?id=' + id_asignacion;
    });
        
    
}
function del_entrega(id_entrega) {
    confirmarDark('Estas seguro de eliminar la entrega',function(){
        window.location = '../controlador/del_entrega.php?id=' + id_entrega;
    });  
}
function del_producto(id_producto) {
    confirmarDark('Estas seguro de eliminar el producto',function(){
        window.location = '../controlador/del_producto.php?id=' + id_producto;
    });  
}
function cerrar() {
    confirmarDark('Estas seguro de cerrar sesion',function(){
        window.location = '../controlador/cerrar_sesion.php';
    });  
}
