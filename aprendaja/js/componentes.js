// =============================================
// COMPONENTES HTML COMPARTILHADOS
// Navbar, Footer, Modais de Login/Cadastro
// =============================================

// Injeta a barra de navegação
function injetarNavbar() {
    const navbarPlaceholder = document.getElementById('navbar-placeholder');
    if (!navbarPlaceholder) return;

    // Todas as páginas do projeto ficam na raiz ou em /html/.
    // Os caminhos são calculados a partir da localização atual, evitando
    // erros como /html/html/tutoriais.html.
const pathname = window.location.pathname || '';
    // Caminhos padronizados: utiliza-se /aprendaja/ como base para garantir
    // que os links funcionem independentemente de estar na raiz ou em /html/.
    // Isso evita erros de navega���o ao clicar na navbar de p�ginas diferentes.
    const rotaRaiz = '/aprendaja/';
    const rotaHtml = '/aprendaja/html/';
    const rotaImg  = '/aprendaja/img/';

    navbarPlaceholder.innerHTML = `
        <nav class="navbar" style="background: white; border-bottom: 2px solid #E5E7EB; padding: 15px 0;">
            <div class="container navbar-inner" style="display: flex; align-items: center; justify-content: space-between; max-width: 1200px; margin: 0 auto; padding: 0 20px;">
                <a href="${rotaRaiz}index.html" class="nav-logo" style="display:flex;align-items:center;gap:12px;text-decoration:none;">
                    <img src="${rotaImg}logo.jpeg" alt="Aprenda Já" style="width:50px;height:50px;border-radius:8px;object-fit:cover;">
                    <div style="display:flex;flex-direction:column;">
                        <strong style="color:#1F2937;text-transform:lowercase;font-size:1.3rem;font-family:'Nunito',sans-serif;">aprenda já</strong>
                        <span style="color:#6B7280;font-size:.85rem;font-family:'Nunito',sans-serif;">Tecnologia para todos</span>
                    </div>
                </a>
                <ul class="nav-links" style="display:flex;gap:20px;list-style:none;margin:0;padding:0;">
                    <li><a href="${rotaRaiz}index.html">🏠 Início</a></li>
                    <li><a href="${rotaHtml}tutoriais.html">📖 Tutoriais</a></li>
                    <li><a href="${rotaHtml}cursos.html">🎓 Cursos</a></li>
                    <li><a href="${rotaHtml}ajuda.html">❓ Ajuda</a></li>
                    <li><a href="${rotaHtml}sobre.html">ℹ️ Sobre nós</a></li>
                </ul>
                <div class="nav-auth" style="display:flex;align-items:center;gap:16px;">
                    <button class="btn-buscar" type="button" onclick="abrirBusca()" style="background:none;border:none;color:#4B5563;font-size:1rem;cursor:pointer;font-weight:600;font-family:'Nunito',sans-serif;">🔍 Buscar</button>
                    <div id="area-deslogado" style="display:flex;align-items:center;gap:10px;">
                        <a href="${rotaHtml}login.html" class="btn btn-login">👤 Entrar</a>
                    </div>
                    <div id="area-logado" class="usuario-menu" style="display:none;align-items:center;gap:10px;position:relative;">
                        <button type="button" class="btn btn-login" onclick="toggleDropdown()">👤 <span id="nome-usuario">Usuário</span> ▾</button>
                        <div id="dropdown-usuario" class="dropdown-usuario" style="position:absolute;right:0;top:calc(100% + 8px);background:white;border:1px solid #E5E7EB;border-radius:12px;padding:8px;display:none;min-width:180px;z-index:1001;box-shadow:0 8px 25px rgba(0,0,0,.12);">
                            <a href="${rotaHtml}favoritos.html" style="display:block;padding:10px;text-decoration:none;">❤️ Favoritos</a>
                            <a href="${rotaHtml}admin.html" id="link-admin" style="display:none;padding:10px;text-decoration:none;">🛠️ Área ADM</a>
                            <button type="button" onclick="fazerLogout()" style="width:100%;text-align:left;background:none;border:0;padding:10px;cursor:pointer;">🚪 Sair</button>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    `;
    const menu = document.getElementById('dropdown-usuario');
    if (menu) menu.style.display = '';
}
// Injeta o footer
function injetarFooter() {
    const prefixo = document.querySelector('meta[name=base-path]')?.content || '';
    const html = `
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-logo">
                        <img src="${prefixo}img/logo.jpeg" alt="Aprenda Já">
                    </div>
                    <p style="color:rgba(255,255,255,0.7); margin-bottom:16px;">
                        Aprender tecnologia nunca foi tão simples!<br>
                        Feito com ❤️ para quem quer continuar crescendo.
                    </p>
                    <p style="color:rgba(255,255,255,0.5); font-size:0.9rem;">
                        📧 contato@aprendaja.com.br
                    </p>
                </div>
                <div>
                    <h4>Navegar</h4>
                    <ul>
                        <li><a href="${prefixo}index.html">🏠 Início</a></li>
                        <li><a href="${prefixo}tutoriais.html">📖 Tutoriais</a></li>
                        <li><a href="${prefixo}cursos.html">🎓 Cursos</a></li>
                        <li><a href="${prefixo}favoritos.html">❤️ Favoritos</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Ajuda</h4>
                    <ul>
                        <li><a href="${prefixo}ajuda.html">❓ Dúvidas frequentes</a></li>
                        <li><a href="${prefixo}sobre.html">ℹ️ Sobre nós</a></li>
                        <li><a href="${prefixo}login.html">👤 Entrar</a></li>
                        <li><a href="${prefixo}cadastro.html">✨ Cadastrar</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 Aprenda Já — Tecnologia para todos. Feito com carinho para o TCC.</p>
            </div>
        </div>
    </footer>`;

    const place = document.getElementById('footer-placeholder');
    if (place) place.outerHTML = html;
    else document.body.insertAdjacentHTML('beforeend', html);
}

// Injeta os modais de login e cadastro
function injetarModais() {
    const html = `
    <!-- MODAL LOGIN -->
    <div class="modal-overlay" id="modal-login">
        <div class="modal-box">
            <div class="modal-header">
                <h2>👋 Bem-vindo(a) de volta!</h2>
                <button class="btn-fechar" onclick="fecharModal('modal-login')">✕</button>
            </div>
            <div class="modal-corpo">
                <p style="color:var(--texto-claro); margin-bottom:24px;">Entre com seu e-mail e senha para continuar aprendendo.</p>
                <form onsubmit="fazerLogin(event)">
                    <div class="form-grupo">
                        <label for="login-email">📧 Seu E-mail</label>
                        <input type="email" name="email" id="login-email" placeholder="seu@email.com" required>
                    </div>
                    <div class="form-grupo">
                        <label for="login-senha">🔒 Sua Senha</label>
                        <input type="password" name="senha" id="login-senha" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primario btn-bloco btn-grande">▶️ Entrar agora</button>
                </form>
                <div style="text-align:center; margin-top:20px; padding-top:20px; border-top:2px solid var(--borda);">
                    <p style="color:var(--texto-claro);">Ainda não tem conta?</p>
                    <button class="btn btn-secundario" style="margin-top:12px;" onclick="fecharModal('modal-login'); abrirModal('modal-cadastro')">
                        ✨ Criar minha conta grátis
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CADASTRO -->
    <div class="modal-overlay" id="modal-cadastro">
        <div class="modal-box">
            <div class="modal-header">
                <h2>✨ Criar minha conta</h2>
                <button class="btn-fechar" onclick="fecharModal('modal-cadastro')">✕</button>
            </div>
            <div class="modal-corpo">
                <p style="color:var(--texto-claro); margin-bottom:24px;">É grátis e rápido! Comece a aprender hoje mesmo.</p>
                <form onsubmit="fazerCadastro(event)">
                    <div class="form-grupo">
                        <label>👤 Seu Nome Completo *</label>
                        <input type="text" name="nome" placeholder="Ex: Maria Silva" required>
                    </div>
                    <div class="form-grupo">
                        <label>📧 Seu E-mail *</label>
                        <input type="email" name="email" placeholder="seu@email.com" required>
                    </div>
                    <div class="form-grupo">
                        <label>📱 Telefone / WhatsApp</label>
                        <input type="tel" name="telefone" placeholder="(11) 99999-9999">
                        <span class="dica">Opcional — para você recuperar o acesso se precisar</span>
                    </div>
                    <div class="form-grupo">
                        <label>🎂 Data de Nascimento</label>
                        <input type="date" name="data_nascimento">
                    </div>
                    <div class="form-grupo">
                        <label>🔒 Crie uma Senha *</label>
                        <input type="password" name="senha" placeholder="Mínimo 6 caracteres" required minlength="6">
                        <span class="dica">Use letras e números para uma senha mais segura</span>
                    </div>
                    <div class="form-grupo">
                        <label>🔒 Confirme a Senha *</label>
                        <input type="password" name="confirmar_senha" placeholder="Digite a senha novamente" required>
                    </div>
                    <button type="submit" class="btn btn-primario btn-bloco btn-grande">✅ Criar minha conta</button>
                </form>
                <div style="text-align:center; margin-top:20px; padding-top:20px; border-top:2px solid var(--borda);">
                    <p style="color:var(--texto-claro);">Já tem conta?</p>
                    <button class="btn btn-secundario" style="margin-top:12px;" onclick="fecharModal('modal-cadastro'); abrirModal('modal-login')">
                        👤 Entrar agora
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="toast-container" class="toast-container"></div>
    `;

    document.body.insertAdjacentHTML('beforeend', html);
}
