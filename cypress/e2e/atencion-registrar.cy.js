describe('Pruebas de Registrar Atención Médica (RF-06)', () => {

  beforeEach(() => {
    cy.visit('http://127.0.0.1:5500/public/pages/atencion/registrar.html');
  });

  it('Debe registrar correctamente la atención de un paciente con cita programada', () => {

        // Datos simulados del paciente
        const paciente = {
            id: 10,
            dni: '31265498',
            nombres: 'María',
            apellido_paterno: 'Torres',
            apellido_materno: 'Díaz',
            historia_clinica: 'HC-000456',
            fecha_nacimiento: '2000-05-15',
            sexo: 'FEMENINO'
        };

        // Cita programada
        const cita = {
            id: 50,
            paciente_id: 10,
            profesional_id: 20,
            fecha: '2026-11-30',
            hora_inicio: '09:00:00',
            estado: 'PROGRAMADA'
        };

        // Interceptar consultas a Supabase
        cy.intercept('GET', '**/rest/v1/pacientes*', {
            statusCode: 200,
            body: [paciente]
        }).as('buscarPaciente');

        cy.intercept('GET', '**/rest/v1/citas*', {
            statusCode: 200,
            body: [cita]
        }).as('buscarCita');

        cy.intercept('GET', '**/rest/v1/profesionales*', {
            statusCode: 200,
            body: [{
                id: 20,
                nombres: 'Carlos',
                apellidos: 'Ramírez',
                especialidad_id: 3
            }]
        }).as('buscarProfesional');

        cy.intercept('GET', '**/rest/v1/especialidades*', {
            statusCode: 200,
            body: [{
                id: 3,
                nombre: 'Medicina General'
            }]
        }).as('buscarEspecialidad');

        // Comprobar que la cita todavía no tiene una atención
        cy.intercept('GET', '**/rest/v1/atenciones*', {
            statusCode: 200,
            body: []
        }).as('consultarAtenciones');

        // Simular el registro de la atención
        cy.intercept('POST', '**/rest/v1/atenciones*', {
            statusCode: 201,
            body: []
        }).as('registrarAtencion');

        // Simular la actualización del estado de la cita
        cy.intercept('PATCH', '**/rest/v1/citas*', {
            statusCode: 204,
            body: ''
        }).as('actualizarCita');

        // Buscar paciente
        cy.get('#dni').type('31265498');
        cy.get('#buscarPacienteForm').submit();

        cy.wait('@buscarPaciente');
        cy.wait('@buscarCita');
        cy.wait('@buscarProfesional');
        cy.wait('@buscarEspecialidad');

        // Verificar los datos recuperados
        cy.get('#nombrePaciente')
            .should('contain.text', 'María Torres Díaz');

        cy.get('#dniPaciente')
            .should('contain.text', '31265498');

        cy.get('#historiaClinica')
            .should('contain.text', 'HC-000456');

        cy.get('#medico')
            .should('contain.text', 'Carlos Ramírez');

        cy.get('#especialidad')
            .should('contain.text', 'Medicina General');

        // Completar los campos clínicos obligatorios
        cy.get('#anamnesis')
            .type('Paciente acude por presentar dolor de cabeza desde hace dos días.');

        cy.get('#examenFisico')
            .type('Presión arterial 120/80 mmHg, frecuencia cardíaca 75 lpm.');

        cy.get('#diagnostico')
            .type('Cefalea.');

        cy.get('#tratamiento')
            .type('Reposo e hidratación; tratamiento según indicación médica.');

        // Completar campos opcionales
        cy.get('#examenesAuxiliares')
            .type('No requiere.');

        cy.get('#observaciones')
            .type('Control si persisten los síntomas.');

        // Registrar atención
        cy.get('#atencionForm')
            .find('button[type="submit"]')
            .click();

        // Comprobar la consulta previa de atenciones
        cy.wait('@consultarAtenciones');

        // Verificar los datos enviados a Supabase
        cy.wait('@registrarAtencion').then(({ request }) => {
            expect(request.body).to.include({
                cita_id: 50,
                paciente_id: 10,
                profesional_id: 20,
                anamnesis: 'Paciente acude por presentar dolor de cabeza desde hace dos días.',
                examen_fisico: 'Presión arterial 120/80 mmHg, frecuencia cardíaca 75 lpm.',
                diagnostico: 'Cefalea.',
                tratamiento: 'Reposo e hidratación; tratamiento según indicación médica.',
                examenes_auxiliares: 'No requiere.',
                observaciones: 'Control si persisten los síntomas.'
            });
        });

        // Verificar que la cita se actualice a ATENDIDA
        cy.wait('@actualizarCita').then(({ request }) => {
            expect(request.body).to.deep.equal({
                estado: 'ATENDIDA'
            });
        });

        // Comprobar el mensaje de éxito
        cy.get('#message')
            .should('be.visible')
            .and('contain.text', 'Atención médica registrada correctamente.');
    });

});