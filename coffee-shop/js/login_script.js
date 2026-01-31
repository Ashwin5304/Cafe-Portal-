const authWrapper = document.querySelector('.auth-wrapper');
const loginTrigger = document.querySelector('.login-trigger');
const registerTrigger = document.querySelector('.register-trigger');

if (registerTrigger) {
    registerTrigger.addEventListener('click', (e) => {
        e.preventDefault();
        authWrapper.classList.add('toggled');
    });
}

if (loginTrigger) {
    loginTrigger.addEventListener('click', (e) => {
        e.preventDefault();
        authWrapper.classList.remove('toggled');
    });
}

// Auto-switch to Signup if URL parameter says so (e.g. login.php?action=register)
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('action') === 'register') {
    authWrapper.classList.add('toggled');
}
