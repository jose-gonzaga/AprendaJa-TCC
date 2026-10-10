// ==========================================================================
// SIMPLES EAD - JavaScript Principal (Sessão, APIs e Modais)
// ==========================================================================

// ---- CONFIGURAÇÃO DE ROTAS DINÂMICAS ----
const BASE_URL = 'http://localhost/aprendaja/';

// ---- NOTIFICAÇÕES TOAST (SEM EMOJIS) ----
function mostrarToast(mensagem, tipo = 'sucesso') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${tipo}`;
    toast.innerHTML = `<span>${mensagem}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 4000);
}

// ---- CHAMADA À API PHP ----
async function chamarAPI(arquivo, acao, dados = {}, metodo = 'POST') {
    try {
        const url = `${BASE_URL}php/${arquivo}?acao=${encodeURIComponent(acao)}`;
        let opcoes = { method: metodo, headers: {}, credentials: 'same-origin' };

        if (metodo === 'POST') {
            const form = new FormData();
            form.append('acao', acao);
            Object.entries(dados).forEach(([k, v]) => form.append(k, v));
            opcoes.body = form;
        }

        const resp = await fetch(url, opcoes);
        return await resp.json();
    } catch (e) {
        console.error('Erro de Comunicação API:', e);
        return { sucesso: false, mensagem: 'Erro de conexão com o servidor. Tente novamente.' };
    }
}

// ---- GESTÃO DE SESSÃO DO USUÁRIO ----
let usuarioAtual = null;
    window.usuarioAtual = null;

function verificarSessaoInicial() {
    try {
        const resp = fetch(`${BASE_URL}php/auth.php?acao=verificar`, { credentials: 'same-origin' });
        resp.then(r => r.json()).then(data => {
            usuarioAtual = data.logado ? data.usuario : null;
            window.usuarioAtual = data.logado ? data.usuario : null;
            atualizarNavbar();
        });
    } catch (e) {
        console.error('Erro ao verificar sessão inicial:', e);
    }
}

async function verificarSessao() {
    try {
        const resp = await fetch(`${BASE_URL}php/auth.php?acao=verificar`, { credentials: 'same-origin' });
        const data = await resp.json();
        usuarioAtual = data.logado ? data.usuario : null;
    window.usuarioAtual = data.logado ? data.usuario : null;
        atualizarNavbar();
        return data.logado;
    } catch (e) {
        return false;
    }
}

function atualizarNavbar() {
    const areaLogado = document.getElementById('area-logado');
    const areaDeslogado = document.getElementById('area-deslogado');
    const nomeUsuario = document.getElementById('nome-usuario');
    const linkAdmin = document.getElementById('link-admin');

    if (usuarioAtual) {
        if (areaLogado) areaLogado.style.display = 'flex';
        if (areaDeslogado) areaDeslogado.style.display = 'none';
        if (nomeUsuario) nomeUsuario.textContent = usuarioAtual.nome.split(' ')[0];

        if (linkAdmin) {
            linkAdmin.style.display = usuarioAtual.is_admin ? 'block' : 'none';
        }
    } else {
        if (areaLogado) areaLogado.style.display = 'none';
        if (areaDeslogado) areaDeslogado.style.display = 'flex';
        if (linkAdmin) linkAdmin.style.display = 'none';
    }
}

// ---- CONTROLE DE MODAIS (LOGIN E CADASTRO) ----
function abrirModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'flex';
        modal.classList.add('aberto');
        document.body.style.overflow = 'hidden';
    }
}

function fecharModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('aberto');
        document.body.style.overflow = '';
    }
}

// Fechar Modal ao Clicar na Área Externa (Overlay)
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.style.display = 'none';
        e.target.classList.remove('aberto');
        document.body.style.overflow = '';
    }
});

// ---- AUTENTICAÇÃO: LOGIN ----
async function fazerLogin(event) {
    event.preventDefault();
    const form = event.target;
    const btn = form.querySelector('button[type=submit]');
    const textoOriginal = btn.innerHTML;
    
    btn.innerHTML = 'Aguarde...';
    btn.disabled = true;

    const dados = {
        email: form.querySelector('[name=email]').value,
        senha: form.querySelector('[name=senha]').value
    };

    const resp = await chamarAPI('auth.php', 'login', dados);

    if (resp.sucesso) {
        usuarioAtual = { nome: resp.nome, is_admin: resp.is_admin || 0 };
    window.usuarioAtual = { nome: resp.nome, is_admin: resp.is_admin || 0 };
        mostrarToast(`Bem-vindo(a), ${resp.nome}!`, 'sucesso');
        fecharModal('modal-login');
        atualizarNavbar();

        const destino = usuarioAtual.is_admin ? `${BASE_URL}html/admin.html` : `${BASE_URL}html/cursos.html`;
        setTimeout(() => { window.location.href = destino; }, 800);
    } else {
        mostrarToast(resp.mensagem || 'E-mail ou senha incorretos.', 'erro');
        btn.innerHTML = textoOriginal;
        btn.disabled = false;
    }
}

// ---- AUTENTICAÇÃO: CADASTRO ----
async function fazerCadastro(event) {
    event.preventDefault();
    const form = event.target;
    const btn = form.querySelector('button[type=submit]');
    const textoOriginal = btn.innerHTML;

    btn.innerHTML = 'Processando...';
    btn.disabled = true;

    const senha = form.querySelector('[name=senha]').value;
    const confirmar = form.querySelector('[name=confirma_senha]')?.value || senha;

    if (senha !== confirmar) {
        mostrarToast('As senhas digitadas não coincidem.', 'erro');
        btn.innerHTML = textoOriginal;
        btn.disabled = false;
        return;
    }

    const dados = {
        nome: form.querySelector('[name=nome]').value,
        email: form.querySelector('[name=email]').value,
        senha: senha,
        telefone: form.querySelector('[name=telefone]')?.value || '',
        nascimento: form.querySelector('[name=nascimento]')?.value || ''
    };

    const resp = await chamarAPI('auth.php', 'cadastrar', dados);

    if (resp.sucesso) {
        mostrarToast(`Conta criada com sucesso! Seja bem-vindo(a), ${resp.nome}.`, 'sucesso');
        fecharModal('modal-cadastro');
        atualizarNavbar();
        setTimeout(() => location.reload(), 1000);
    } else {
        mostrarToast(resp.mensagem || 'Erro ao realizar cadastro.', 'erro');
        btn.innerHTML = textoOriginal;
        btn.disabled = false;
    }
}

// ---- LOGOUT DA SESSÃO ----
async function fazerLogout() {
    await chamarAPI('auth.php', 'logout', {});
usuarioAtual = null;
    window.usuarioAtual = null;
    mostrarToast('Sessão encerrada.', 'info');
    setTimeout(() => { window.location.href = `${BASE_URL}index.html`; }, 800);
}

// ---- FAVORITOS ----
async function favoritar(tipo, id, btn) {
    if (!usuarioAtual) {
        mostrarToast('Faça login para salvar seus cursos favoritos.', 'aviso');
        abrirModal('modal-login');
        return;
    }

    const dados = tipo === 'curso' ? { curso_id: id } : { tutorial_id: id };
    const resp = await chamarAPI('api.php', 'favoritar', dados);

    if (resp.sucesso) {
        const favoritado = resp.favoritado;
        btn.textContent = favoritado ? 'Salvo' : 'Favoritar';
        mostrarToast(resp.mensagem, 'sucesso');
    }
}

// ---- MENU DROPDOWN DE USUÁRIO ----
function toggleDropdown() {
    const menu = document.getElementById('dropdown-usuario');
    if (menu) {
        menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
    }
}

document.addEventListener('click', (e) => {
    const menu = document.getElementById('dropdown-usuario');
    if (menu && !e.target.closest('#area-logado')) {
        menu.style.display = 'none';
    }
});

// ---- INICIALIZAÇÃO DA PÁGINA ----
document.addEventListener('DOMContentLoaded', () => {
    verificarSessao();

    // Destaque para link ativo na navegação
    const paginaAtual = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-links a').forEach(link => {
        const hrefLink = link.getAttribute('href');
        if (hrefLink && hrefLink.includes(paginaAtual) && paginaAtual !== '') {
            link.classList.add('active');
        }
    });
});