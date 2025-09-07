describe('My First Test', function () {

    it('Verify Title-Positive Test', function () {
        cy.visit("https://opensource-demo.orangehrmlive.com/")
        cy.title().should('eq', 'OrangeHRM')
    })
    it('verify Title-Negative Tetst', function () {
        cy.visit("https://opensource-demo.orangehrmlive.com/")
        cy.title().should('eq', 'OrangeHRM')
    })
})