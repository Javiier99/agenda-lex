import {comprobarFormulario} from '../global/formularioCrearCliente.js';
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