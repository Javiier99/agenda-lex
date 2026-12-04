const buttonNuevoCliente = document.querySelector(".pageCliente-div--button");
const popupSection = document.querySelector(".dashboard-popup-nuevaTarea");
const cerrarPopupSection = document.querySelector(".cerrarPopupCliente");

buttonNuevoCliente.addEventListener("click", ()=>{
    popupSection.classList.toggle("hidden");
})

cerrarPopupSection.addEventListener("click", ()=>{
    popupSection.classList.toggle("hidden");
})


const formularioCliente = document.querySelector(".popupCliente-div-form");

formularioCliente.addEventListener("submit", (e)=>{
    // Input

    const inputClienteNombre = document.querySelector(".inputClienteNombre").value;
    const inputClienteApellido = document.querySelector(".inputClienteApellido").value;
    const inputClienteCorreo = document.querySelector(".inputClienteCorreo").value;
    const inputClienteTelefono = document.querySelector(".inputClienteTelefono").value;
    const inputClienteDni = document.querySelector(".inputClienteDni").value;
    const inputClienteEmpresa = document.querySelector(".inputClienteEmpresa").value;


    // Errores:
    const errorNombre = document.querySelector(".errorNombre");
    const errorApellidos = document.querySelector(".errorApellidos");
    const errorCorreos = document.querySelector(".errorCorreos");
    const errorTelefono = document.querySelector(".errorTelefono");
    const errorDni = document.querySelector(".errorDni");
    const errorEmpresa = document.querySelector(".errorEmpresa");

    errorNombre.textContent = "";
    errorCorreos.textContent = "";
    let errores = 0;

    if(inputClienteNombre.length < 3){
        errorNombre.textContent = "Debes de colocar un nombre valido más de 2 caracteres";
        errores++;
    }

    if(!inputClienteCorreo.includes("@")){
        errorCorreos.textContent = "Debes de colocar un correo valido";
        errores++;
    }


    
    if(errores != 0){
        e.preventDefault();
    }




})

const formularioEditarCliente = document.querySelector(".cliente-popup");
const verFormulario = document.querySelector(".cliente-editar-button");
const cerrarPestaña = document.querySelector(".cerrarPopupModificarCliente");

verFormulario.addEventListener("click", ()=>{
    formularioEditarCliente.classList.toggle("hidden");
    console.log("Hola");
})
cerrarPestaña.addEventListener("click", ()=>{
    formularioEditarCliente.classList.toggle("hidden");
    console.log("Hola");
})





const buttonCrearNuevaTarea = document.querySelector(".button-crear-nueva-tarea");
const formularioNuevaTarea = document.querySelector(".cliente-popup-nuevaTarea");
const cerrarPestañaNuevaTarea = document.querySelector(".cerrarPopupNuevaTarea");

buttonCrearNuevaTarea.addEventListener("click", ()=>{
    formularioNuevaTarea.classList.toggle("hidden");
    console.log("Hola");
})
cerrarPestañaNuevaTarea.addEventListener("click", ()=>{
    formularioNuevaTarea.classList.toggle("hidden");
    console.log("Hola");
})







