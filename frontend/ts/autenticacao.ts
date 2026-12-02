const tabs = document.querySelectorAll<HTMLElement>('[data-auth-tab]');
const panels = document.querySelectorAll<HTMLElement>('[data-auth-panel]');
const message = document.getElementById('auth-message');

function activateAuth(target: string) {
    tabs.forEach((tab) => {
        const active = tab.dataset.authTab === target;
        tab.classList.toggle('is-active', active);
        tab.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    panels.forEach((panel) => {
        panel.hidden = panel.dataset.authPanel !== target;
    });
    history.replaceState(null, '', target === 'cadastro' ? '#cadastro' : location.pathname + location.search);
}

tabs.forEach((tab) => tab.addEventListener('click', () => activateAuth(tab.dataset.authTab ?? 'login')));

const params = new URLSearchParams(location.search);
if (location.hash === '#cadastro') activateAuth('cadastro');
function mostrarMensagem(texto: string, sucesso = false): void {
    if (!message) return;
    message.textContent = texto;
    message.className = sucesso ? 'form-message is-success' : 'form-message is-error';
    message.hidden = false;
}

switch (params.get('erro')) {
    case 'login':
        mostrarMensagem('Nome ou senha inválidos. Verifique os dados e tente novamente.');
        break;
    case 'cadastro':
        activateAuth('cadastro');
        mostrarMensagem('Não foi possível criar a conta. O nome ou e-mail pode já estar em uso.');
        break;
    case 'inatividade':
        mostrarMensagem('Sua sessão expirou. Entre novamente para continuar.');
        break;
    default:
        if (params.get('cadastro') === 'sucesso') {
            mostrarMensagem('Conta criada com sucesso! Agora você já pode entrar.', true);
        }
}
