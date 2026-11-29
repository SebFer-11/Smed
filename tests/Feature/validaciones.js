export function validarDNI(dni) {
    return /^\d{8}$/.test(dni);
}