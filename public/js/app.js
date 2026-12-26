// Validaciones cliente y confirmaciones con jQuery clasico (sin handlers inline)
$(document).ready(function() {
    $('form.js-confirm-form').on('submit', function(e) {
        var mensaje = $(this).data('confirm') || '¿Confirmar accion?';
        if (!window.confirm(mensaje)) {
            e.preventDefault();
            return false;
        }
        return true;
    });

    $('form:not(.js-confirm-form)').on('submit', function() {
        var email = $(this).find('input[type="email"]').val();
        if (email && email.indexOf('@') === -1) {
            alert('Por favor ingrese un correo electronico valido');
            return false;
        }
        return true;
    });
});
