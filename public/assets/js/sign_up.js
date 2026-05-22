document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.signup-form');
    if (form) {
        form.addEventListener('submit', function (e) {
            const pw = form.password.value;
            const cpw = form.confirm_password ? form.confirm_password.value : '';
            if (pw !== cpw) {
                alert('Passwords do not match!');
                e.preventDefault();
            }
        });
    }
});