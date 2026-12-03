export function comprobarFormulario(inputTituloTarea, selectCliente, inputFechaFinTarea, textAreaTarea, errorTitulo, errorCliente, errorFecha, errorDescripcion){
    errorTitulo.textContent = "";
    errorCliente.textContent = "";
    errorFecha.textContent = "";
    errorDescripcion.textContent = "";


    let error = 0;
    console.log(inputTituloTarea.length)
    
    if(inputTituloTarea.length < 4){
        
        errorTitulo.textContent = "El título debe de contener más de 4 caracteres";
        error++;
    }

    if(selectCliente == ""){
        errorCliente.textContent = "Debes escoger un cliente";
        error++;
    }

    const hoy = new Date();
    const anio = hoy.getFullYear();
    const mes = String(hoy.getMonth() + 1).padStart(2, '0');
    const dia = String(hoy.getDate()).padStart(2, '0');
    const fechaActual = `${anio}-${mes}-${dia}`;

    if(fechaActual > inputFechaFinTarea || inputFechaFinTarea == ""){
        errorFecha.textContent = "La fecha debe de ser futura";
        error++;
    }

    
    if(error != 0){
        return false;
    }

} 