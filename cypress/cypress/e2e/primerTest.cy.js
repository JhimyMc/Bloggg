describe('Navegación del Módulo de Posts', () => {

    // Prueba para validar la página de bienvenida de posts
    it('Debe visitar la página de bienvenida del módulo de Posts', () => {
        // Visita la URL de bienvenida de posts
        cy.visit('http://bloggg.test/posts-bienvenida');

        // Afirma que el texto "Bienvenido a la interfaz de gestión de posts." está visible en la página
        cy.contains('Bienvenido a la interfaz de gestión de posts.');
    });

    // Prueba para validar la página de creación de posts
    it('Debe visitar la página de creación de Posts', () => {
        // Visita la URL de creación de posts
        cy.visit('http://bloggg.test/posts/create');

        // Afirma que el texto del formulario de creación está visible
        cy.contains('Formulario para crear un nuevo post');
    });

});