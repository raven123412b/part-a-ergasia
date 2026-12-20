document.querySelectorAll('[data-auth-form]').forEach(button => {
    button.addEventListener('click', () => {
        window.location.assign('authentication.php#' + button.dataset.authForm);
    });
});

document.querySelectorAll('.password-toggle').forEach(button => {
    const field = document.getElementById(button.getAttribute('aria-controls'));
    const fieldLabel = button.dataset.visibilityLabel || 'password';
    const icon = button.querySelector('i');

    button.addEventListener('click', () => {
        const show = field.type === 'password';
        field.type = show ? 'text' : 'password';
        button.setAttribute('aria-label', (show ? 'Hide ' : 'Show ') + fieldLabel);
        icon.classList.toggle('fa-eye', !show);
        icon.classList.toggle('fa-eye-slash', show);
    });
});

const signIn = document.getElementById('signIn');
const signUp = document.getElementById('signUp');

if (signIn && signUp) {
    const passwordEncoder = new TextEncoder();
    const signupPassword = document.getElementById('signup-password');
    const passwordConfirmation = document.getElementById('signup-password-confirmation');
    const requiredMessages = {
        username: 'Enter your username.',
        email: 'Enter your email address.',
        password: 'Enter your password.',
        password_confirmation: 'Confirm your password.',
        registrationCode: 'Enter your registration code.',
    };

    const showMessage = (message, variant, title, body) => {
        message.classList.remove('is-warning', 'is-danger', 'is-success');
        message.classList.add(variant);
        message.querySelector('.message-header p').textContent = title;
        message.querySelector('.message-body').textContent = body;
        message.hidden = false;
    };

    const validateField = (field) => {
        const { name, value } = field;
        const isPassword = name === 'password';
        const isConfirmation = field === passwordConfirmation;
        if (!((isPassword || isConfirmation) ? value : value.trim())) return requiredMessages[name];

        if (isConfirmation) return value === signupPassword.value ? '' : 'The passwords do not match.';

        if (field.validity.typeMismatch) return 'Enter a valid email address.';
        if (!isPassword) return '';

        if (passwordEncoder.encode(value).byteLength > 72) {
            return 'Use a password of no more than 72 bytes.';
        }

        if (field.id === 'signup-password') {
            if (Array.from(value).length < 9) return 'Use at least 9 characters.';
            if (!/\p{Nd}/u.test(value)) return 'Include at least one digit.';
            if (!/[\p{P}\p{S}]/u.test(value)) return 'Include at least one special character, such as ! or #.';
        }

        if (field.validity.patternMismatch || /[\u0000\r\n\u2028\u2029]/u.test(value)) {
            return 'Enter your password on a single line using valid characters.';
        }

        return '';
    };

    const showFieldError = (field, error) => {
        const help = document.getElementById(field.id + '-error');
        help.textContent = error;
        help.hidden = !error;

        if (error) {
            field.setAttribute('aria-invalid', 'true');
        } else {
            field.removeAttribute('aria-invalid');
        }
    };

    passwordConfirmation.addEventListener('blur', () => {
        if (passwordConfirmation.value) showFieldError(passwordConfirmation, validateField(passwordConfirmation));
    });

    for (const view of [signIn, signUp]) {
        const form = view.querySelector('form');
        const fields = [...form.querySelectorAll('input[required]')];
        const message = view.querySelector('.auth-message');

        form.noValidate = true;

        form.addEventListener('submit', (event) => {
            const invalidFields = fields.filter(field => {
                const error = validateField(field);
                showFieldError(field, error);
                return Boolean(error);
            });

            if (invalidFields.length) {
                event.preventDefault();
                showMessage(message, 'is-warning', 'Check the form', 'Correct the highlighted fields and try again.');
                invalidFields[0].focus();
            }
        });

        form.addEventListener('input', (event) => {
            const field = event.target;
            if (!fields.includes(field)) return;

            if (field.hasAttribute('aria-invalid')) showFieldError(field, validateField(field));
            if (field === signupPassword && passwordConfirmation.value) {
                showFieldError(passwordConfirmation, validateField(passwordConfirmation));
            }

            if (message.classList.contains('is-warning') && !form.querySelector('[aria-invalid="true"]')) {
                message.hidden = true;
            }
        });

        message.querySelector('.delete').addEventListener('click', () => {
            message.hidden = true;
            const nextField = form.querySelector('[aria-invalid="true"]') || fields[0];
            nextField.focus();
        });
    }

    const params = new URLSearchParams(window.location.search);
    const formStatus = params.get('status');
    const registrationMessages = new Map([
        ['password-mismatch', 'The passwords do not match. Enter the same password in both fields.'],
        ['invalid-registration-code', 'The registration code does not match the selected role.'],
        ['invalid-registration', 'Enter a valid username and email address.'],
        ['invalid-password', 'Use at least 9 characters with a digit and a special character. Maximum 72 bytes.'],
        ['duplicate', 'That username or email is already in use.'],
        ['registration-error', 'Registration could not be completed. Please try again.'],
    ]);
    const loginMessages = new Map([
        ['registered', 'Your account is ready. Sign in with your email and password.'],
        ['invalid-login', 'Incorrect email or password.'],
        ['login-error', 'Sign-in could not be completed. Please try again.'],
    ]);

    const registrationMessage = registrationMessages.get(formStatus);
    const loginMessage = loginMessages.get(formStatus);
    const defaultToRegister = Boolean(registrationMessage) ||
        (!loginMessage && params.get('view') === 'register');

    const updateForm = () => {
        const { hash } = window.location;
        const showRegister = hash === '#signUp' || (hash !== '#signIn' && defaultToRegister);
        signIn.hidden = showRegister;
        signUp.hidden = !showRegister;
    };

    updateForm();
    window.addEventListener('hashchange', updateForm);

    if (registrationMessage || loginMessage) {
        const view = registrationMessage ? signUp : signIn;
        const message = view.querySelector('.auth-message');
        const success = formStatus === 'registered';
        const title = success ? 'Account created' : (registrationMessage ? 'Registration failed' : 'Sign-in failed');
        showMessage(message, success ? 'is-success' : 'is-danger', title, registrationMessage || loginMessage);
        window.addEventListener('load', () => {
            requestAnimationFrame(() => {
                if (!view.hidden && !message.hidden && document.activeElement === document.body) message.focus();
            });
        }, { once: true });
    }
}
