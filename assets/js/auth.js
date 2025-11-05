document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.querySelector('#loginModal form');
    
    if (!loginForm) return;

    const errorMessageDiv = loginForm.querySelector('.login-error');
    const inputFields = loginForm.querySelectorAll('input');

    if (errorMessageDiv) {
        inputFields.forEach(input => {
            input.addEventListener('input', () => {
                errorMessageDiv.classList.remove('show');
                errorMessageDiv.textContent = '';
            });
        });
    }

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const identificador = loginForm.querySelector('#identificador').value.trim();
        const senha = loginForm.querySelector('#senha').value;

        if (!identificador || !senha) {
            if (errorMessageDiv) {
                errorMessageDiv.textContent = 'Preencha todos os campos!';
                errorMessageDiv.classList.add('show');
            }
            return;
        }

        const submitBtn = loginForm.querySelector('button[type="submit"], .login-submit');
        const originalText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Entrando...';

        try {
            const formData = new FormData();
            formData.append('identificador', identificador);
            formData.append('senha', senha);

            const response = await fetch('login.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                // Login bem-sucedido
                const primeiroNome = data.usuario.nome.split(' ')[0];
                
                if (typeof showTopNotification === 'function') {
                    showTopNotification(`Bem-vindo(a) de volta, ${primeiroNome}!`, 'success');
                }
                
                // Fecha o modal
                const loginModal = document.getElementById('loginModal');
                if (loginModal) loginModal.classList.add('hidden');

                // Recarrega a página após 1.5 segundos
                setTimeout(() => {
                    window.location.reload();
                }, 1500);

            } else {
                // Erro no login
                if (errorMessageDiv) {
                    errorMessageDiv.textContent = data.message || 'Usuário ou senha incorretos.';
                    errorMessageDiv.classList.add('show');
                }
                
                // Reabilita o botão
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }

        } catch (error) {
            console.error('Erro ao processar login:', error);
            if (errorMessageDiv) {
                errorMessageDiv.textContent = 'Erro de conexão. Tente novamente.';
                errorMessageDiv.classList.add('show');
            }
            
            // Reabilita o botão
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
});