import { describe, it, expect } from 'vitest';
import { validarDNI } from '../../tests/Feature/validaciones';

describe('Validación de DNI', () => {

    it('Debe aceptar un DNI de 8 dígitos', () => {
        expect(validarDNI('45678912')).toBe(true);
    });

    it('Debe rechazar un DNI con menos de 8 dígitos', () => {
        expect(validarDNI('456789')).toBe(false);
    });

    it('Debe rechazar letras en el DNI', () => {
        expect(validarDNI('4567AB12')).toBe(false);
    });

    it('Debe rechazar un DNI vacío', () => {
        expect(validarDNI('')).toBe(false);
    });

});