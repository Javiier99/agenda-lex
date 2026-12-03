import {comprobarFormulario} from '../global/formularioCrearCliente.js';

const buttonNuevaTarea = document.querySelector(".dashboard-main-section2-div1-div-nuevaTarea");
const popupSection = document.querySelector(".dashboard-popup-nuevaTarea");
const cerrarPopupSection = document.querySelector(".cerrarPopupDashboard");

buttonNuevaTarea.addEventListener("click", ()=>{
    popupSection.classList.toggle("hidden");
})

cerrarPopupSection.addEventListener("click", ()=>{
    popupSection.classList.toggle("hidden");
})


// Comprobar si los datos de la tarea son correctos antes de enviar


const formularioDashboard = document.querySelector(".pageTask-div-div1-form");

formularioDashboard.addEventListener("submit", (e)=>{

    const inputTituloTarea = document.querySelector(".tituloTarea").value;
    const selectCliente = document.getElementById("seleccionarCliente").value;
    const inputFechaFinTarea = document.getElementById("fechaFinTarea").value;
    const textAreaTarea = document.getElementById("descripcionTarea").value;

    const errorTitulo = document.querySelector(".errorTitulo");
    const errorCliente = document.querySelector(".errorCliente");
    const errorFecha = document.querySelector(".errorFecha");
    const errorDescripcion = document.querySelector(".errorDescripcion");

    let resultado = comprobarFormulario(inputTituloTarea, selectCliente, inputFechaFinTarea, textAreaTarea, errorTitulo, errorCliente, errorFecha, errorDescripcion);
    
    if(resultado == false){
        e.preventDefault();
    }
})





















