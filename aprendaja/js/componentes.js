// =============================================
// COMPONENTES HTML COMPARTILHADOS
// Navbar, Footer, Modais de Login/Cadastro
// =============================================

// Injeta a barra de navegação
function injetarNavbar(prefixoCaminho = "") {
    const navbarPlaceholder = document.getElementById('navbar-placeholder');
    if (!navbarPlaceholder) return;

    // Lógica para mapear as pastas dependendo de onde o usuário está navegando
    // Detecta automaticamente se estamos na raiz ou na pasta html/ baseado no caminho atual
    const pathname = window.location.pathname || '';
    const naRaiz = (prefixoCaminho === "html/") || 
                   (!pathname.includes('html') && pathname !== '/html/');
    
    const rotaRaiz = naRaiz ? "./html/" : "../";
    const rotaHtml = naRaiz ? "./html/" : ".";
    const rotaImg  = naRaiz ? "./img/" : "../img/";

    navbarPlaceholder.innerHTML = `
        <nav class="navbar" style="background: white; border-bottom: 2px solid #E5E7EB; padding: 15px 0;">
            <div class="container navbar-inner" style="display: flex; align-items: center; justify-content: space-between; max-width: 1200px; margin: 0 auto; padding: 0 20px;">
                <a href="${rotaRaiz}index.html" class="nav-logo" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                    <img src="${rotaImg}logo.jpeg" alt="Aprenda Já" style="width: 50px; height: 50px; border-radius: 8px; object-fit: cover;">
                    <div style="display: flex; flex-direction: column;">
                        <strong style="color: #1F2937; text-transform: lowercase; font-size: 1.3rem; font-family: 'Nunito', sans-serif;">aprenda já</strong>
                        <span style="color: #6B7280; font-size: 0.85rem; font-family: 'Nunito', sans-serif;">Tecnologia para todos</span>
                    </div>
                </a>
                <ul class="nav-links" style="display: flex; gap: 20px; list-style: none; margin: 0; padding: 0;">
                    <li><a href="${rotaRaiz}index.html" style="text-decoration: none; color: #4B5563; font-weight: 600; font-family: 'Nunito', sans-serif;">🏠 Início</a></li>
                    <li><a href="${rotaHtml}tutoriais.html" style="text-decoration: none; color: #4B5563; font-weight: 600; font-family: 'Nunito', sans-serif;">📖 Tutoriais</a></li>
                    <li><a href="${rotaHtml}cursos.html" style="text-decoration: none; color: #4B5563; font-weight: 600; font-family: 'Nunito', sans-serif;">🎓 Cursos</a></li>
                    <li><a href="${rotaHtml}favoritos.html" style="text-decoration: none; color: #4B5563; font-weight: 600; font-family: 'Nunito', sans-serif;">❤️ Favoritos</a></li>
                    <li><a href="${rotaHtml}ajuda.html" style="text-decoration: none; color: #4B5563; font-weight: 600; font-family: 'Nunito', sans-serif;">❓ Ajuda</a></li>
                    <li><a href="${rotaHtml}sobre.html" style="text-decoration: none; color: #4B5563; font-weight: 600; font-family: 'Nunito', sans-serif;">ℹ️ Sobre nós</a></li>
                </ul>
                <div class="nav-auth" style="display: flex; align-items: center; gap: 16px;">
                    <button class="btn-buscar" style="background: none; border: none; color: #4B5563; font-size: 1rem; cursor: pointer; font-weight: 600; font-family: 'Nunito', sans-serif;">🔍 Buscar</button>
                    <a href="${rotaHtml}login.html" class="btn btn-login" style="background: #2563EB; color: white; padding: 8px 20px; border-radius: 50px; text-decoration: none; font-weight: 600; font-family: 'Nunito', sans-serif;">👤 Entrar</a>
                </div>
            </div>
        </nav>
    `;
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