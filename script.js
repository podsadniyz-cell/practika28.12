document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('leadForm');
    if (!form) return;
    const errorsBox = document.getElementById('formErrors');

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        errorsBox.textContent = '';

        const name = form.name.value.trim();
        const email = form.email.value.trim();
        const phone = form.phone.value.trim();
        const errors = [];

        if (name === '') errors.push('Укажите имя.');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push('Некорректный адрес email.');
        if (phone !== '' && phone.replace(/\D/g, '').length < 10) errors.push('Телефон должен содержать не менее 10 цифр.');

        if (errors.length) {
            errorsBox.textContent = errors.join(' ');
            return;
        }

        const data = new FormData(form);
        fetch(form.action, { method: 'POST', body: data })
            .then(r => r.json())
            .then(resp => {
                if (resp.success) {
                    window.location.href = 'index.php?success=1';
                } else {
                    errorsBox.textContent = Object.values(resp.errors).join(' ');
                }
            })
            .catch(() => {
                errorsBox.textContent = 'Ошибка сервера. Попробуйте позже.';
            });
    });
});
