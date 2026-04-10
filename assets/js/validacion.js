// Esperamos a que el DOM esté completamente cargado antes de ejecutar el código
document.addEventListener("DOMContentLoaded",function(){
// Obtenemos el formulario de contacto por su ID
let form=document.getElementById("formContacto");

// Si el formulario existe, le agregamos un evento de submit para validar los campos
if(form){
form.addEventListener("submit",function(e){
let nombre=document.getElementById("nombre").value.trim();
let email=document.getElementById("email").value.trim();
let mensaje=document.getElementById("mensaje").value.trim();
// Validamos que los campos no estén vacíos
if(nombre===""||email===""||mensaje===""){
alert("Todos los campos son obligatorios");
e.preventDefault();
}

});

};

// Funcionalidad para mostrar/ocultar contraseñas
const togglePasswordButtons = document.querySelectorAll('.toggle-password');

togglePasswordButtons.forEach(button => {
    button.addEventListener('click', function() {
        // Buscamos a qué input pertenece este botón gracias al data-target
        const targetId = this.getAttribute('data-target');
        const input = document.getElementById(targetId);
        const icon = this.querySelector('i'); // Buscamos el icono de FontAwesome

        // Si es tipo password, lo cambiamos a texto y tachamos el ojo
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            // Si es texto, lo volveamos a ocultar y ponemos el ojo normal
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
});

});
