const authForm = document.getElementById('formLogin');

if (authForm) {
    authForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const button = authForm.querySelector('[type="submit"]');
        const error = authForm.querySelector('[role="alert"]');
        const label = button.innerHTML;
        button.disabled = true;
        button.textContent = button.dataset.busyLabel;
        error.hidden = true;

        try {
            const response = await fetch(authForm.action, {
                method: 'POST',
                body: new FormData(authForm),
                headers: { Accept: 'application/json' },
            });
            const data = await response.json();
            if (response.ok && Number(data.responCode) === 1) {
                window.location.assign(authForm.dataset.successUrl);
                return;
            }
            error.textContent = typeof data.respon === 'string' && data.respon
                ? data.respon
                : 'Periksa isian Anda, lalu coba lagi.';
        } catch {
            error.textContent = 'Permintaan belum berhasil diproses. Coba lagi.';
        }
        error.hidden = false;
        button.innerHTML = label;
        button.disabled = false;
    });
}
