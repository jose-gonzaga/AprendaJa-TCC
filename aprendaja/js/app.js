// =============================================
// APRENDA JÁ - JavaScript Principal
// =============================================

// ---- CONFIGURAÇÃO ----
const BASE_URL = window.location.origin + '/aprendaja/';

// ---- TOAST (Notificações) ----
function mostrarToast(mensagem, tipo = 'sucesso') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }
    const icones = { sucesso: '✅', erro: '❌', aviso: '⚠️', info: 'ℹ️' };
    const toast = document.createElement('div');
    toast.className = `toast ${tipo}`;
    toast.innerHTML = `<span class="toast-icon">${icones[tipo] || '✅'}</span><span>${mensagem}</span>`;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
}

// ---- CHAMADA API ----
async function chamarAPI(arquivo, acao, dados = {}, metodo = 'POST') {
    try {
        const url = `${BASE_URL}php/${arquivo}?acao=${encodeURIComponent(acao)}`;
        let opcoes = { method: metodo, headers: {} };
        if (metodo === 'POST') {
            const form = new FormData();
            form.append('acao', acao);
            Object.entries(dados).forEach(([k, v]) => form.append(k, v));
            opcoes.body = form;
        }
        const resp = await fetch(url, opcoes);
        return await resp.json();
    } catch (e) {
        console.error('Erro API:', e);
        return { sucesso: false, mensagem: 'Erro de conexão. Tente novamente.' };
    }
}

// ---- SESSÃO ----
let usuarioAtual = null;

async function verificarSessao() {
    try {
        const resp = await fetch(`${BASE_URL}php/auth.php?acao=verificar`, { credentials: 'same-origin' });
        const data = await resp.json();
        usuarioAtual = data.logado ? data.usuario : null;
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

        const avatar = document.getElementById('avatar-letra');
        if (avatar) avatar.textContent = usuarioAtual.nome.charAt(0).toUpperCase();

        // Mostrar link de admin se for administrador
        if (linkAdmin) {
            linkAdmin.style.display = usuarioAtual.is_admin ? 'block' : 'none';
        }
    } else {
        if (areaLogado) areaLogado.style.display = 'none';
        if (areaDeslogado) areaDeslogado.style.display = 'flex';
        if (linkAdmin) linkAdmin.style.display = 'none';
    }
}

// ---- MODAL LOGIN / CADASTRO ----
function abrirModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('aberto');
    document.body.style.overflow = 'hidden';
}

function fecharModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.remove('aberto');
    document.body.style.overflow = '';
}

// Fechar modal ao clicar fora
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('aberto');
        document.body.style.overflow = '';
    }
});

// ---- LOGIN ----
async function fazerLogin(event) {
    event.preventDefault();
    const form = event.target;
    const btn = form.querySelector('button[type=submit]');
    const originalText = btn.innerHTML;
    btn.innerHTML = '⏳ Entrando...';
    btn.disabled = true;

    const dados = {
        email: form.querySelector('[name=email]').value,
        senha: form.querySelector('[name=senha]').value
    };

    const resp = await chamarAPI('auth.php', 'login', dados);

    if (resp.sucesso) {
        usuarioAtual = { nome: resp.nome, is_admin: resp.is_admin || 0 };
        mostrarToast(`Bem-vindo(a), ${resp.nome}! 😊`, 'sucesso');
        fecharModal('modal-login');
        atualizarNavbar();
        // Redirecionar conforme tipo de usuário
        const destino = usuarioAtual.is_admin ? `${BASE_URL}html/admin.html` : `${BASE_URL}html/cursos.html`;
        setTimeout(() => { window.location.href = destino; }, 1000);
    } else {
        mostrarToast(resp.mensagem, 'erro');
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}

// ---- CADASTRO ----
async function fazerCadastro(event) {
    event.preventDefault();
    const form = event.target;
    const btn = form.querySelector('button[type=submit]');
    btn.innerHTML = '⏳ Cadastrando...';
    btn.disabled = true;

    const senha = form.querySelector('[name=senha]').value;
    const confirmar = form.querySelector('[name=confirmar_senha]').value;

    if (senha !== confirmar) {
        mostrarToast('As senhas não coincidem!', 'erro');
        btn.innerHTML = '✅ Criar minha conta';
        btn.disabled = false;
        return;
    }

    const dados = {
        nome: form.querySelector('[name=nome]').value,
        email: form.querySelector('[name=email]').value,
        senha: senha,
        data_nascimento: form.querySelector('[name=data_nascimento]')?.value || '',
        telefone: form.querySelector('[name=telefone]')?.value || ''
    };

    const resp = await chamarAPI('auth.php', 'cadastrar', dados);

    if (resp.sucesso) {
        mostrarToast(`Conta criada com sucesso! Bem-vindo(a), ${resp.nome}! 🎉`, 'sucesso');
        fecharModal('modal-cadastro');
        atualizarNavbar();
        setTimeout(() => location.reload(), 1200);
    } else {
        mostrarToast(resp.mensagem, 'erro');
        btn.innerHTML = '✅ Criar minha conta';
        btn.disabled = false;
    }
}

// ---- LOGOUT ----
async function fazerLogout() {
    await chamarAPI('auth.php', 'logout', {});
    usuarioAtual = null;
    mostrarToast('Até logo! 👋', 'info');
    setTimeout(() => { window.location.href = `${BASE_URL}index.html`; }, 1000);
}

function comecarAprender() {
    if (!usuarioAtual) {
        abrirModal('modal-login');
    } else {
        window.location.href = `${BASE_URL}html/cursos.html`;
    }
}

// ---- FAVORITAR ----
async function favoritar(tipo, id, btn) {
    if (!usuarioAtual) {
        mostrarToast('Faça login para salvar favoritos! 😊', 'aviso');
        abrirModal('modal-login');
        return;
    }
    const dados = tipo === 'curso' ? { curso_id: id } : { tutorial_id: id };
    const resp = await chamarAPI('api.php', 'favoritar', dados);
    if (resp.sucesso) {
        const favoritado = resp.favoritado;
        btn.textContent = favoritado ? '❤️' : '🤍';
        btn.title = favoritado ? 'Remover dos favoritos' : 'Adicionar aos favoritos';
        mostrarToast(resp.mensagem, 'sucesso');
    }
}

// ---- DROPDOWN USUÁRIO ----
function toggleDropdown() {
    const menu = document.getElementById('dropdown-usuario');
    if (menu) menu.classList.toggle('aberto');
}

document.addEventListener('click', (e) => {
    const menu = document.getElementById('dropdown-usuario');
    if (menu && !e.target.closest('.usuario-menu')) {
        menu.classList.remove('aberto');
    }
});

// ---- HAMBURGER ----
function toggleMenu() {
    const nav = document.querySelector('.navbar-nav');
    if (nav) nav.classList.toggle('aberto');
}

// ---- BUSCA ----
function abrirBusca() {
    const termo = prompt('O que você quer aprender? 🔍');
    if (termo && termo.trim()) {
        window.location.href = `${BASE_URL}html/tutoriais.html?busca=${encodeURIComponent(termo.trim())}`;
    }
}

// ---- INICIALIZAÇÃO ----
document.addEventListener('DOMContentLoaded', () => {
    verificarSessao();

    // Link ativo na navbar
    const pagina = window.location.pathname;
    document.querySelectorAll('.navbar-nav a').forEach(link => {
        if (link.href && pagina.includes(link.getAttribute('href').split('/').pop()?.split('.')[0])) {
            link.classList.add('ativo');
        }
    });
});