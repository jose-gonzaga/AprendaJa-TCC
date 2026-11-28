// Safe BASE_URL declaration - globally available, computed once
// Uses bare assignment (not const/let/var) so it becomes a global variable.
// The typeof check ensures it runs only once even if the script reloads.
if (typeof BASE_URL === 'undefined') {
  BASE_URL = (function () {
    try {
      const path = window.location.pathname || '';
      const origin = window.location.origin || '';
      const m = path.match(/^(.*\/aprendaja\/)/i);
      if (m) return origin + m[1];
      if (path.includes('/html/')) {
        return origin + path.split('/html/')[0] + '/';
      }
      const parts = path.split('/').filter(Boolean);
      if (parts.length >= 1) {
        return origin + '/' + parts[0] + '/';
      }
    } catch (e) {}
    return 'http://localhost/aprendaja/';
  })();
}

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

 setTimeout(() =>{
 toast.remove();
 }, 4000);
}

async function chamarAPI(arquivo, acao, dados = {}, metodo = 'POST') {
 try {
 const url = `${BASE_URL}php/${arquivo}?acao=${encodeURIComponent(acao)}`;
 let opcoes = { method: metodo, headers: {}, credentials: 'same-origin' };

 if (metodo === 'POST') {
 const form = new FormData();
 form.append('acao', acao);
 Object.entries(dados).forEach(([k, v]) => {
 if (v !== undefined && v !== null) form.append(k, v);
 });

 const csrfToken = await getCsrfToken();
 if (csrfToken) {
 form.append('csrf_token', csrfToken);
 }

 opcoes.body = form;
 }

 const resp = await fetch(url, opcoes);
 const texto = await resp.text();
 let data;
 try {
 data = JSON.parse(texto);
 } catch (parseErr) {
 console.error('Resposta não-JSON da API:', texto.slice(0, 300));
 return {
 sucesso: false,
 mensagem: resp.ok
 ? 'Resposta inválida do servidor.'
 : `Erro do servidor (${resp.status}). Verifique se o Apache/MySQL estão ligados e se o banco foi importado.`
 };
 }
 return data;
 } catch (e) {
 console.error('Erro de Comunicação API:', e, 'URL:', `${BASE_URL}php/${arquivo}`);
 return {
 sucesso: false,
 mensagem: 'Erro de conexão com o servidor. Confira se o XAMPP (Apache + MySQL) está ativo e a URL: ' + BASE_URL
 };
 }
}

window.csrfTokenCache = null;

async function getCsrfToken() {
 const meta = document.querySelector('meta[name="csrf-token"]');
 if (meta) return meta.getAttribute('content');

 if (window.csrfTokenCache) return window.csrfTokenCache;

 const match = document.cookie.match(/(?:^|; )csrf_token=([^;]+)/);
 if (match) return decodeURIComponent(match[1]);

 try {
 const resp = await fetch(`${BASE_URL}php/api.php?acao=csrf_token`, { credentials: 'same-origin' });
 const data = await resp.json();
 if (data.sucesso && data.token) {
 window.csrfTokenCache = data.token;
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

usuarioAtual = null;
window.usuarioAtual = null;

let authCache = null;
let authCacheTime = 0;
const AUTH_CACHE_DURATION = 30000;

let authChannel = null;
try {
 authChannel = new BroadcastChannel('aprendaja-auth');
} catch (e) {
 authChannel = null;
}

function invalidateAuthCache() {
 authCache = null;
 authCacheTime = 0;
 usuarioAtual = null;
 window.usuarioAtual = null;
 atualizarNavbar();

 if (authChannel) {
 authChannel.postMessage({ type: 'auth-changed', loggedIn: false });
 } else {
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

 if (authChannel) {
 authChannel.postMessage({ type: 'auth-changed', loggedIn: !!user, user });
 } else {
 localStorage.setItem('aprendaja-auth-sync', Date.now().toString());
 }
}

if (authChannel) {
 authChannel.onmessage = (event) =>{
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
 window.addEventListener('storage', (event) =>{
 if (event.key === 'aprendaja-auth-sync') {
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
 // Controlar botão Login Rápido conforme o estado da sessão
const btnLoginRapido = document.querySelector('.hero-buttons .btn-secondary');

if (btnLoginRapido) {
    btnLoginRapido.style.display = usuarioAtual ? 'none' : '';
}
}

let _overlayFocoAnterior = null;
let _overlayAtivoId = null;
let _overlayTipo = null;

function _elementosFocaveis(container) {
 if (!container) return [];
 const seletor = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
 return Array.from(container.querySelectorAll(seletor)).filter(el =>{
 const style = window.getComputedStyle(el);
 return style.display !== 'none' && style.visibility !== 'hidden' && !el.hasAttribute('disabled');
 });
}

function _ativarTrapTeclado(e) {
 if (!_overlayAtivoId) return;

 if (e.key === 'Escape') {
 e.preventDefault();
 fecharOverlayAtivo();
 return;
 }

 if (e.key !== 'Tab') return;

 const container = document.getElementById(_overlayAtivoId);
 if (!container) return;

 const visivel = container.classList.contains('aberto')
 || container.classList.contains('active')
 || container.classList.contains('aberta')
 || container.style.display === 'block'
 || container.style.display === 'flex';
 if (!visivel) return;

 const focaveis = _elementosFocaveis(container);
 if (focaveis.length === 0) {
 e.preventDefault();
 return;
 }
 const primeiro = focaveis[0];
 const ultimo = focaveis[focaveis.length - 1];

 if (e.shiftKey) {
 if (document.activeElement === primeiro || !container.contains(document.activeElement)) {
 e.preventDefault();
 ultimo.focus();
 }
 } else {
 if (document.activeElement === ultimo || !container.contains(document.activeElement)) {
 e.preventDefault();
 primeiro.focus();
 }
 }
}

function _focarPrimeiroNoOverlay(container) {
 requestAnimationFrame(() =>{
 const input = container.querySelector('input:not([type="hidden"]), select, textarea');
 const closeBtn = container.querySelector('.modal-close, .btn-fechar');
 const focaveis = _elementosFocaveis(container);
 if (input) {
 input.focus();
 } else if (focaveis.length) {
 focaveis[0].focus();
 } else if (closeBtn) {
 closeBtn.focus();
 } else {
 const box = container.querySelector('.modal-box') || container;
 if (box && box.tabIndex < 0) box.tabIndex = -1;
 if (box && typeof box.focus === 'function') box.focus();
 }
 });
}

function registrarOverlayAberto(id, tipo, preservarFocoAnterior) {
 if (!preservarFocoAnterior) {
 _overlayFocoAnterior = document.activeElement;
 }
 _overlayAtivoId = id;
 _overlayTipo = tipo || 'modal';
}

function fecharOverlayAtivo() {
 if (!_overlayAtivoId) return;
 const id = _overlayAtivoId;
 const tipo = _overlayTipo;

 if (tipo === 'dropdown') {
 fecharDropdownUsuario(true);
 return;
 }
 if (tipo === 'painel') {
 const painel = document.getElementById(id);
 if (painel) {
 painel.classList.remove('aberta');
 const btn = document.getElementById('toggle-lateral');
 if (btn) {
 btn.setAttribute('aria-expanded', 'false');
 }
 }
 _restaurarFocoOverlay();
 return;
 }
 fecharModal(id);
}

function _restaurarFocoOverlay() {
 _overlayAtivoId = null;
 _overlayTipo = null;
 if (_overlayFocoAnterior && typeof _overlayFocoAnterior.focus === 'function') {
 try { _overlayFocoAnterior.focus(); } catch (err) {  }
 }
 _overlayFocoAnterior = null;
}

function abrirModal(id) {
 const modal = document.getElementById(id);
 if (!modal) return;

 if (_overlayAtivoId && _overlayAtivoId !== id && _overlayTipo === 'modal') {
 const outro = document.getElementById(_overlayAtivoId);
 if (outro) {
 outro.style.display = 'none';
 outro.classList.remove('aberto');
 outro.classList.remove('active');
 }
 registrarOverlayAberto(id, 'modal', true);
 } else {
 fecharDropdownUsuario(false);
 registrarOverlayAberto(id, 'modal', false);
 }

 modal.style.display = 'flex';
 modal.classList.add('aberto');
 modal.classList.add('active');
 document.body.style.overflow = 'hidden';

 if (!modal.hasAttribute('role')) {
 modal.setAttribute('role', 'dialog');
 modal.setAttribute('aria-modal', 'true');
 }

 _focarPrimeiroNoOverlay(modal);
}

function fecharModal(id) {
 const modal = document.getElementById(id);
 if (!modal) return;

 modal.style.display = 'none';
 modal.classList.remove('aberto');
 modal.classList.remove('active');
 document.body.style.overflow = '';

 if (_overlayAtivoId === id) {
 _restaurarFocoOverlay();
 }
}

document.addEventListener('click', (e) =>{
 if (e.target.classList.contains('modal-overlay') &&
 (e.target.classList.contains('aberto') || e.target.classList.contains('active'))) {
 const id = e.target.id;
 if (id) {
 fecharModal(id);
 } else {
 e.target.style.display = 'none';
 e.target.classList.remove('aberto');
 e.target.classList.remove('active');
 document.body.style.overflow = '';
 _restaurarFocoOverlay();
 }
 }
});

document.addEventListener('keydown', _ativarTrapTeclado);

function toggleDropdownUsuario() {
 const menu = document.getElementById('dropdown-usuario');
 const btn = document.querySelector('#area-logado >button, [onclick*="toggleDropdownUsuario"]');
 if (!menu) return;

 const aberto = menu.style.display === 'block';
 if (aberto) {
 fecharDropdownUsuario(true);
 } else {
 if (_overlayTipo === 'modal' && _overlayAtivoId) {
 fecharModal(_overlayAtivoId);
 }
 menu.style.display = 'block';
 menu.setAttribute('role', 'menu');
 registrarOverlayAberto('dropdown-usuario', 'dropdown', false);
 if (btn) {
 btn.setAttribute('aria-expanded', 'true');
 btn.setAttribute('aria-haspopup', 'true');
 }
 requestAnimationFrame(() =>{
 const itens = _elementosFocaveis(menu);
 if (itens.length) itens[0].focus();
 });
 }
}

function fecharDropdownUsuario(restaurarFoco) {
 const menu = document.getElementById('dropdown-usuario');
 const btn = document.querySelector('#area-logado >button');
 if (menu) {
 menu.style.display = 'none';
 }
 if (btn) {
 btn.setAttribute('aria-expanded', 'false');
 }
 if (_overlayAtivoId === 'dropdown-usuario') {
 if (restaurarFoco) {
 _restaurarFocoOverlay();
 } else {
 _overlayAtivoId = null;
 _overlayTipo = null;
 }
 }
}

window.toggleDropdown = toggleDropdownUsuario;

document.addEventListener('click', (e) =>{
 const menu = document.getElementById('dropdown-usuario');
 if (menu && menu.style.display === 'block' && !e.target.closest('#area-logado')) {
 fecharDropdownUsuario(true);
 }
});

function toggleLateralAcessivel() {
 const painel = document.getElementById('sala-lateral');
 const btn = document.getElementById('toggle-lateral');
 if (!painel) return;

 const aberto = painel.classList.toggle('aberta');
 if (btn) {
 btn.setAttribute('aria-expanded', aberto ? 'true' : 'false');
 btn.setAttribute('aria-controls', 'sala-lateral');
 }
 if (aberto) {
 registrarOverlayAberto('sala-lateral', 'painel', false);
 _focarPrimeiroNoOverlay(painel);
 } else if (_overlayAtivoId === 'sala-lateral') {
 _restaurarFocoOverlay();
 }
}
window.toggleLateralAcessivel = toggleLateralAcessivel;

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

  // Permanece na página atual se já for a home; caso contrário, volta para a home
  const path = window.location.pathname || '';
  const estaNaHome = path.endsWith('index.html') || path.endsWith('/aprendaja/') || path === '/';
  if (!estaNaHome) {
    window.location.href = `${BASE_URL}html/index.html`;
  } else {
    atualizarNavbar();
  }
} else {
 mostrarToast(resp.mensagem || 'E-mail ou senha incorretos.', 'erro');
 btn.innerHTML = textoOriginal;
 btn.disabled = false;
 }
}

async function fazerCadastro(event) {
 event.preventDefault();
 const form = event.target;
 const btn = form.querySelector('button[type=submit]');
 const textoOriginal = btn.innerHTML;

 btn.innerHTML = 'Processando...';
 btn.disabled = true;

 const senha = form.querySelector('[name=senha]').value;
 const confirmar = form.querySelector('[name=confirma_senha]')?.value ?? '';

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
 data_nascimento: form.querySelector('[name=nascimento]')?.value || form.querySelector('[name=data_nascimento]')?.value || ''
 };

 const resp = await chamarAPI('auth.php', 'cadastrar', dados);

 if (resp.sucesso) {
 const user = { nome: resp.nome, is_admin: 0 };
 updateAuthCache(user);
 mostrarToast(`Conta criada com sucesso! Seja bem-vindo(a), ${resp.nome}.`, 'sucesso');
 fecharModal('modal-cadastro');
const destino = `${BASE_URL}html/cursos.html`;
  window.location.href = destino;
 } else {
 mostrarToast(resp.mensagem || 'Erro ao realizar cadastro.', 'erro');
 btn.innerHTML = textoOriginal;
 btn.disabled = false;
 }
}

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
 if (resp.resetUrl) {
 mostrarToast(`Link: ${resp.resetUrl}`, 'info');
 }
 } else {
 mostrarToast(resp.mensagem || 'Erro ao solicitar recuperação.', 'erro');
 }
}

async function fazerLogout() {
 await chamarAPI('auth.php', 'logout', {});
 invalidateAuthCache();
 mostrarToast('Sessão encerrada.', 'info');
 window.location.href = `${BASE_URL}html/index.html`;
}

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

document.addEventListener('DOMContentLoaded', () =>{
 verificarSessao();

 const paginaAtual = window.location.pathname.split('/').pop();
 document.querySelectorAll('.nav-links a').forEach(link =>{
 const hrefLink = link.getAttribute('href');
 if (hrefLink && hrefLink.includes(paginaAtual) && paginaAtual !== '') {
 link.classList.add('active');
 }
 });
});
