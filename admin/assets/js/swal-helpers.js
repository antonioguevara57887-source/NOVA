// ─── SweetAlert Helpers para SIAA (SweetAlert2 v9+) ────────────────────────

function swalConfirm(event, titulo, texto) {
    event.preventDefault();
    var href = event.currentTarget.href;
    Swal.fire({
        icon: 'warning',
        title: titulo || '¿Estas seguro?',
        text: texto || 'Esta accion no se puede deshacer',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Si, eliminar',
        cancelButtonText: 'Cancelar'
    }).then(function(result) {
        if (result.isConfirmed) {
            window.location.href = href;
        }
    });
    return false;
}

function swalConfirmForm(event, titulo, texto) {
    event.preventDefault();
    var form = event.currentTarget;
    Swal.fire({
        icon: 'warning',
        title: titulo || '¿Estas seguro?',
        text: texto || 'Esta accion no se puede deshacer',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Si, continuar',
        cancelButtonText: 'Cancelar'
    }).then(function(result) {
        if (result.isConfirmed) {
            form.submit();
        }
    });
    return false;
}

function swalToast(tipo, titulo) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: tipo || 'success',
        title: titulo || 'Operacion exitosa',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true
    });
}

$(document).ready(function() {
    var params = new URLSearchParams(window.location.search);
    if (params.get('ok') === '1') {
        swalToast('success', 'Guardado correctamente');
    } else if (params.get('ok') === 'del') {
        swalToast('success', 'Eliminado correctamente');
    } else if (params.get('ok') === 'upd') {
        swalToast('success', 'Actualizado correctamente');
    }
});
