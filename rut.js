function validarRut(rut) {
    rut = rut.replace(/\./g, '').replace('-', '');
    const cuerpo = rut.slice(0, -1);
    const dv = rut.slice(-1).toUpperCase();

    let suma = 0, multiplo = 2;
    for (let i = cuerpo.length - 1; i >= 0; i--) {
        suma += parseInt(cuerpo.charAt(i)) * multiplo;
        multiplo = multiplo < 7 ? multiplo + 1 : 2;
    }

    const dvEsperado = 11 - (suma % 11);
    const dvFinal = dvEsperado === 11 ? '0' : dvEsperado === 10 ? 'K' : dvEsperado.toString();

    return dv === dvFinal;
}

function validarFormulario() {
    const rut = document.querySelector('[name="rut"]').value;
    const fecha = document.querySelector('[name="fecha_nacimiento"]').value;

    if (!validarRut(rut)) {
        alert("RUT inválido.");
        return false;
    }

    if (new Date(fecha) > new Date()) {
        alert("La fecha de nacimiento no puede ser futura.");
        return false;
    }

    return true;
}