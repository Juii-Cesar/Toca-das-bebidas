// ============================================
// sessao.js - VERIFICAÇÃO E GERENCIAMENTO DE SESSÃO PHP
// ============================================

document.addEventListener('DOMContentLoaded', async () => { 
    
    // Atualiza ícone do carrinho se a função existir
    if (typeof updateCartIcon === 'function') {
        updateCartIcon();
    }

    // Verifica se o usuário está logado via PHP
    try {
        const response = await fetch('verificador_sessao.php');
        const sessaoData = await response.json();

        if (!sessaoData.loggedIn) {
            // Usuário NÃO está logado - mantém comportamento padrão
            return;
        }

        // ===== USUÁRIO ESTÁ LOGADO =====
        const usuarioLogado = sessaoData;
        const openModalBtn = document.getElementById('openModalBtn');
        const openModalBtnMobile = document.getElementById('openModalBtnMobile');
        const loginModal = document.getElementById('loginModal');

        if (!openModalBtn || !loginModal) return;

        // Função para mostrar o painel do usuário logado
        const handleAccountClick = (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            const modalContent = loginModal.querySelector('.modal-content');
            const primeiroNome = usuarioLogado.nome.split(' ')[0];

            // Altera o modal para o modo "logado"
            modalContent.innerHTML = `
                <img src="assets/img/img_reserve/close_black_36dp.png" alt="Fechar" class="close-btn-account">
                <h2>Sua Conta</h2>
                <div class="user-info-modal">
                    <p>Bem-vindo(a) de volta,</p>
                    <h3>${primeiroNome}</h3> 
                    <button id="logoutBtn" class="login-submit">Sair</button>
                </div>
            `;

            // Adiciona evento de fechar
            const closeBtn = modalContent.querySelector('.close-btn-account');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    loginModal.classList.add('hidden');
                });
            }

            // Adiciona evento de logout
            const logoutBtn = document.getElementById('logoutBtn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', async () => {
                    try {
                        await fetch('logout.php');
                        
                        if (typeof showTopNotification === 'function') {
                            showTopNotification('Você foi desconectado com sucesso.', 'info');
                        }
                        
                        setTimeout(() => {
                            window.location.href = 'index.php';
                        }, 1500);
                    } catch (error) {
                        console.error('Erro ao fazer logout:', error);
                        
                        if (typeof showTopNotification === 'function') {
                            showTopNotification('Erro ao desconectar. Tente novamente.', 'error');
                        }
                    }
                });
            }

            loginModal.classList.remove('hidden');
        };

        // Remove eventos anteriores e adiciona novos
        const newOpenBtn = openModalBtn.cloneNode(true);
        openModalBtn.parentNode.replaceChild(newOpenBtn, openModalBtn);
        newOpenBtn.addEventListener('click', handleAccountClick);

        if (openModalBtnMobile) {
            const newOpenBtnMobile = openModalBtnMobile.cloneNode(true);
            openModalBtnMobile.parentNode.replaceChild(newOpenBtnMobile, openModalBtnMobile);
            newOpenBtnMobile.addEventListener('click', handleAccountClick);
        }

        // Evento para fechar modal ao clicar fora
        loginModal.addEventListener('click', (e) => {
            if (e.target === loginModal) {
                loginModal.classList.add('hidden');
            }
        });

    } catch (error) {
        console.error('Erro ao verificar sessão:', error);
    }
});