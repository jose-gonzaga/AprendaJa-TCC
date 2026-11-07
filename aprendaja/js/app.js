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
            
            // Adicionar token CSRF se disponível
            const csrfToken = await getCsrfToken();
            if (csrfToken) {
                form.append('csrf_token', csrfToken);
            }
            
            opcoes.body = form;
        }

        const resp = await fetch(url, opcoes);
        return await resp.json();
    } catch (e) {
        console.error('Erro de Comunicação API:', e);
        return { sucesso: false, mensagem: 'Erro de conexão com o servidor. Tente novamente.' };
    }
}

// Obter token CSRF do servidor (via meta tag, cache ou fetch on-demand)
let csrfTokenCache = null;

async function getCsrfToken() {
    // Tentar obter do meta tag
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) return meta.getAttribute('content');
    
    // Tentar obter do cache em memória
    if (csrfTokenCache) return csrfTokenCache;
    
    // Tentar obter do cookie (fallback)
    const match = document.cookie.match(/(?:^|; )csrf_token=([^;]+)/);
    if (match) return decodeURIComponent(match[1]);
    
    // Fetch on-demand se não houver token disponível
    try {
        const resp = await fetch(`${BASE_URL}php/api.php?acao=csrf_token`, { credentials: 'same-origin' });
        const data = await resp.json();
        if (data.sucesso && data.token) {
            csrfTokenCache = data.token;
            // Atualizar meta tag para uso futuro
            let meta = document.querySelector('meta[name="csrf-token"]');
            if (!meta) {
                meta = document.createElement('meta');
                meta.name = 'csrf-token';
                document.head.appendChild(meta);
            }
            meta.setAttribute('content', data.token);
            return data.token;
        }
    } catch (e) {
        console.warn('Não foi possível obter token CSRF:', e);
    }
    
    return null;
}

// ---- GESTÃO DE SESSÃO DO USUÁRIO ----
let usuarioAtual = null;
window.usuarioAtual = null;

// Cache simples para evitar requisições duplicadas de auth
let authCache = null;
let authCacheTime = 0;
const AUTH_CACHE_DURATION = 30000; // 30 segundos

// Canal para sincronização entre abas
let authChannel = null;
try {
    authChannel = new BroadcastChannel('aprendaja-auth');
} catch (e) {
    // BroadcastChannel não suportado (ex: Safari antigo), usar storage event como fallback
    authChannel = null;
}

function invalidateAuthCache() {
    authCache = null;
    authCacheTime = 0;
    usuarioAtual = null;
    window.usuarioAtual = null;
    atualizarNavbar();
    
    // Notificar outras abas
    if (authChannel) {
        authChannel.postMessage({ type: 'auth-changed', loggedIn: false });
    } else {
        // Fallback: storage event
        localStorage.setItem('aprendaja-auth-sync', Date.now().toString());
    }
}

function updateAuthCache(user) {
    const now = Date.now();
    if (user) {
        authCache = user;
        authCacheTime = now;
        usuarioAtual = user;
        window.usuarioAtual = user;
    } else {
        authCache = null;
        authCacheTime = 0;
        usuarioAtual = null;
        window.usuarioAtual = null;
    }
    atualizarNavbar();
    
    // Notificar outras abas
    if (authChannel) {
        authChannel.postMessage({ type: 'auth-changed', loggedIn: !!user, user });
    } else {
        localStorage.setItem('aprendaja-auth-sync', Date.now().toString());
    }
}

// Escutar mudanças de outras abas
if (authChannel) {
    authChannel.onmessage = (event) => {
        if (event.data?.type === 'auth-changed') {
            if (event.data.loggedIn) {
                authCache = event.data.user;
                authCacheTime = Date.now();
                usuarioAtual = event.data.user;
                window.usuarioAtual = event.data.user;
            } else {
                authCache = null;
                authCacheTime = 0;
                usuarioAtual = null;
                window.usuarioAtual = null;
            }
            atualizarNavbar();
        }
    };
} else {
    // Fallback: storage event
    window.addEventListener('storage', (event) => {
        if (event.key === 'aprendaja-auth-sync') {
            // Forçar verificação na próxima chamada
            authCache = null;
            authCacheTime = 0;
        }
    });
}

async function verificarSessao(force = false) {
    const now = Date.now();
    if (!force && authCache && (now - authCacheTime) < AUTH_CACHE_DURATION) {
        usuarioAtual = authCache;
        window.usuarioAtual = authCache;
        atualizarNavbar();
        return !!authCache;
    }
    
    try {
        const resp = await fetch(`${BASE_URL}php/auth.php?acao=verificar`, { credentials: 'same-origin' });
        const data = await resp.json();
        usuarioAtual = data.logado ? data.usuario : null;
        window.usuarioAtual = data.logado ? data.usuario : null;
        authCache = usuarioAtual;
        authCacheTime = now;
        atualizarNavbar();
        return data.logado;
    } catch (e) {
        console.error('Erro ao verificar sessão:', e);
        return false;
    }
}

// Função legada mantida para compatibilidade
function verificarSessaoInicial() {
    return verificarSessao();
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
        const user = { nome: resp.nome, is_admin: resp.is_admin || 0 };
        updateAuthCache(user);
        mostrarToast(`Bem-vindo(a), ${resp.nome}!`, 'sucesso');
        fecharModal('modal-login');

        const destino = user.is_admin ? `${BASE_URL}html/admin.html` : `${BASE_URL}html/cursos.html`;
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
        const user = { nome: resp.nome, is_admin: 0 };
        updateAuthCache(user);
        mostrarToast(`Conta criada com sucesso! Seja bem-vindo(a), ${resp.nome}.`, 'sucesso');
        fecharModal('modal-cadastro');
        const destino = `${BASE_URL}html/cursos.html`;
        setTimeout(() => { window.location.href = destino; }, 800);
    } else {
        mostrarToast(resp.mensagem || 'Erro ao realizar cadastro.', 'erro');
        btn.innerHTML = textoOriginal;
        btn.disabled = false;
    }
}

// ---- AUTENTICAÇÃO: RECUPERAR SENHA ----
async function fazerRecuperarSenha(event) {
    event.preventDefault();
    const form = event.target;
    const btn = form.querySelector('button[type=submit]');
    const textoOriginal = btn.innerHTML;

    btn.innerHTML = 'Enviando...';
    btn.disabled = true;

    const email = form.querySelector('[name=email]').value;
    const resp = await chamarAPI('auth.php', 'recuperar_senha', { email });

    btn.innerHTML = textoOriginal;
    btn.disabled = false;

    if (resp.sucesso) {
        mostrarToast(resp.mensagem || 'Link de redefinição enviado.', 'sucesso');
        fecharModal('modal-recuperar-senha');
        // Mostrar o link de redefinição para o usuário
        if (resp.resetUrl) {
            mostrarToast(`Link: ${resp.resetUrl}`, 'info');
        }
    } else {
        mostrarToast(resp.mensagem || 'Erro ao solicitar recuperação.', 'erro');
    }
}

// ---- LOGOUT DA SESSÃO ----
async function fazerLogout() {
    await chamarAPI('auth.php', 'logout', {});
    invalidateAuthCache();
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
function toggleDropdownUsuario() {
    const menu = document.getElementById('dropdown-usuario');
    if (menu) {
        menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
    }
}

// Alias para compatibilidade
window.toggleDropdown = toggleDropdownUsuario;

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