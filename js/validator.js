/**
 * FormValidator Class - Handles real-time client-side validation using OOP
 */
class FormValidator {
    /**
     * Initializes the validator on a specific form element
     * @param {HTMLFormElement} formElement 
     */
    constructor(formElement) {
        this.form = formElement;
        this.init();
    }

    /**
     * Set up event listeners for inputs
     */
    init() {
        if (!this.form) return;

        const inputs = this.form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            // Validate on keyup, change, and blur
            input.addEventListener('input', () => this.validateField(input));
            input.addEventListener('blur', () => this.validateField(input));
        });

        // Full validation check on submit
        this.form.addEventListener('submit', (e) => {
            let isFormValid = true;
            
            inputs.forEach(input => {
                const isFieldValid = this.validateField(input);
                if (!isFieldValid) {
                    isFormValid = false;
                }
            });

            // If form is invalid, block submit and focus first bad element
            if (!isFormValid) {
                e.preventDefault();
                const firstInvalid = this.form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalid.focus();
                }
            }
        });
    }

    /**
     * Validates a single input field
     * @param {HTMLInputElement|HTMLSelectElement|HTMLTextAreaElement} input 
     * @returns {boolean}
     */
    validateField(input) {
        const value = input.value.trim();
        const id = input.id || input.name;
        let isValid = true;
        let errorMsg = '';

        // 1. Required field validation
        if (input.hasAttribute('required') && value === '') {
            isValid = false;
            errorMsg = 'Este campo es obligatorio.';
        }
        // 2. Email format validation
        else if (input.type === 'email' && value !== '') {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                errorMsg = 'Por favor, introduce un correo electrónico válido.';
            }
        }
        // 3. Password minimum length validation
        else if (input.type === 'password' && (id === 'password' || input.name === 'password') && value !== '') {
            if (value.length < 8) {
                isValid = false;
                errorMsg = 'La contraseña debe tener al menos 8 caracteres.';
            }
        }
        // 4. Confirm password matching validation
        else if (id === 'confirm_password' || input.name === 'confirm_password') {
            const passwordField = this.form.querySelector('#password') || this.form.querySelector('input[name="password"]');
            if (passwordField && value !== passwordField.value) {
                isValid = false;
                errorMsg = 'Las contraseñas no coinciden.';
            }
        }

        this.updateUI(input, isValid, errorMsg);
        return isValid;
    }

    /**
     * Updates field classes and inserts help text below the input field
     * @param {HTMLInputElement} input 
     * @param {boolean} isValid 
     * @param {string} errorMsg 
     */
    updateUI(input, isValid, errorMsg) {
        const group = input.closest('.form-group');
        if (!group) return;

        let feedback = group.querySelector('.feedback-msg');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'feedback-msg';
            group.appendChild(feedback);
        }

        if (isValid) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
            feedback.textContent = '';
            feedback.classList.remove('active');
        } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            feedback.textContent = errorMsg;
            feedback.classList.add('active');
        }
    }
}
