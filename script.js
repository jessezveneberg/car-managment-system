document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
            let valid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.borderColor = '#dc3545';
                } else {
                    input.style.borderColor = '#ced4da';
                }
            });

            if (form.id === 'registerForm') {
                const password = document.getElementById('password');
                const confirmPassword = document.getElementById('confirm_password');
                if (password.value.length < 6) {
                    valid = false;
                    password.style.borderColor = '#dc3545';
                    alert('Пароль має містити щонайменше 6 символів!');
                }
                if (password.value !== confirmPassword.value) {
                    valid = false;
                    confirmPassword.style.borderColor = '#dc3545';
                    alert('Паролі не збігаються!');
                }
            }

            if (!valid) {
                e.preventDefault();
            }
        });
    });
});
document.querySelectorAll('select option').forEach(option => {
    option.style.color = '#333333';
});