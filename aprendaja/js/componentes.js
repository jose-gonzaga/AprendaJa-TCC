// ==========================================================================
// COMPONENTES HTML COMPARTILHADOS - SIMPLES EAD
// Navbar, Footer e Modais de Login / Cadastro
// ==========================================================================

// Injeta a barra de navegação superior (Navbar)
function injetarNavbar() {
    const navbarPlaceholder = document.getElementById('navbar-placeholder');
    if (!navbarPlaceholder) return;

    // Detecta o caminho base relativo para evitar erros ao mudar de página
    const metaTag = document.querySelector('meta[name=base-path]');
    const prefixo = metaTag ? metaTag.content : '../';

    navbarPlaceholder.innerHTML = `
        <header class="top-header">
            <div class="header-container">
                <a href="${prefixo}index.html" class="logo-area" title="Voltar para a Página Inicial">
                    <img src="${prefixo}img/logo.jpeg" alt="Simples EAD">
                </a>

                <ul class="nav-links">
                    <li><a href="${prefixo}html/cursos.html">Categorias</a></li>
                    <li><a href="${prefixo}html/cursos.html">Cursos Online</a></li>
                    <li><a href="${prefixo}html/tutoriais.html">Tutoriais</a></li>
                </ul>

                <div class="search-box">
                    <input type="text" id="input-busca-nav" placeholder="Qual curso você está procurando?">
                    <button type="button" onclick="executarBuscaNav()">Buscar</button>
                </div>

                <div class="header-actions">
                    <div id="area-deslogado">
                        <button type="button" class="nav-links" onclick="abrirModal('modal-login')">Área do Aluno</button>
                        <button type="button" class="btn btn-white" onclick="abrirModal('modal-cadastro')">Cadastre-se</button>
                        <a href="${prefixo}html/sobre.html" class="btn btn-accent">Para Empresas</a>
                    </div>

                    <div id="area-logado">
                        <button type="button" class="btn btn-white" onclick="toggleDropdownUsuario()">
                            <span id="nome-usuario">Usuário</span> ▾
                        </button>
                        <div id="dropdown-usuario" class="dropdown-menu" style="display:none; position:absolute; right:0; top:100%; background:white; min-width:180px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-radius:8px; padding:8px; z-index:1000;">
                            <a href="${prefixo}html/favoritos.html" style="display:block; padding:8px 12px; color:#333; text-decoration:none;">Meus Cursos</a>
                            <a href="${prefixo}html/admin.html" id="link-admin" style="display:none; padding:8px 12px; color:#333; text-decoration:none;">Painel Admin</a>
                            <button type="button" onclick="fazerLogout()" style="width:100%; text-align:left; background:none; border:none; padding:8px 12px; color:#e11d48; cursor:pointer; font-weight:600;">Sair</button>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    `;

    // Injetar CSRF token como meta tag se usuário logado
    fetch(`${prefixo}php/api.php?acao=csrf_token`, { credentials: 'same-origin' })
        .then(r => r.json())
        .then(data => {
            if (data.sucesso && data.token) {
                const meta = document.createElement('meta');
                meta.name = 'csrf-token';
                meta.content = data.token;
                document.head.appendChild(meta);
            }
        })
        .catch(() => {});
}

// Injeta o Rodapé (Footer)
function injetarFooter() {
    const metaTag = document.querySelector('meta[name=base-path]');
    const prefixo = metaTag ? metaTag.content : '../';
    
    const footerHTML = `
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <img src="${prefixo}img/logo.jpeg" alt="Simples EAD" style="height:40px; margin-bottom:1rem; object-fit:contain;">
                <p style="font-size:0.85rem; color:#64748b; line-height:1.5;">
                    Capacitação profissional acessível e moderna.<br>
                    Certificados válidos em todo o território nacional.
                </p>
            </div>
            <div class="footer-col">
                <h4>Para Você</h4>
                <ul>
                    <li><a href="javascript:void(0)" onclick="abrirModal('modal-login')">Ambiente do Aluno</a></li>
                    <li><a href="javascript:void(0)" onclick="abrirModal('modal-cadastro')">Cadastre-se</a></li>
                    <li><a href="${prefixo}html/tutoriais.html">Autenticar Certificado</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Sobre Nós</h4>
                <ul>
                    <li><a href="${prefixo}html/sobre.html">Quem Somos</a></li>
                    <li><a href="${prefixo}html/ajuda.html">Central de Atendimento</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Simples EAD — TCC João Cursino. Todos os direitos reservados.</p>
        </div>
    </footer>`;

    const place = document.getElementById('footer-placeholder');
    if (place) {
        place.outerHTML = footerHTML;
    } else {
        document.body.insertAdjacentHTML('beforeend', footerHTML);
    }
}

// Injeta os Modais de Login, Cadastro e Recuperação de Senha (Sem emojis, totalmente estilizados e com botão X funcional)
function injetarModais() {
    // Evita duplicar o modal caso já exista no DOM
    if (document.getElementById('modal-login')) return;

    const modaisHTML = `
    <!-- MODAL LOGIN -->
    <div class="modal-overlay" id="modal-login" style="display:none;">
        <div class="modal-box">
            <div class="modal-left">
                <h2>Bem-vindo(a)!</h2>
                <p>Informe seus dados de login para acessar sua área de aluno de maneira simples.</p>
            </div>
            <div class="modal-right">
                <button type="button" class="modal-close" onclick="fecharModal('modal-login')" title="Fechar">&times;</button>
                <h3>Identifique-se</h3>
                <p class="modal-subtitle" style="font-size:0.85rem; color:#64748b; margin-bottom:1.5rem;">Digite suas credenciais para continuar</p>
                
                <form onsubmit="fazerLogin(event)">
                    <div class="form-group">
                        <label for="login-email">Seu E-mail</label>
                        <input type="email" id="login-email" name="email" placeholder="seu@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="login-senha">Sua Senha</label>
                        <input type="password" id="login-senha" name="senha" placeholder="Digite sua senha" required>
                    </div>
                    <button type="submit" class="btn-submit">Entrar agora</button>
                </form>

                <div style="text-align:center; margin-top:1.5rem; padding-top:1rem; border-top:1px solid #e2e8f0;">
                    <p style="font-size:0.85rem; color:#64748b;">Ainda não tem conta?</p>
                    <button type="button" class="btn-secondary-link" style="border:none; cursor:pointer;" onclick="fecharModal('modal-login'); abrirModal('modal-cadastro')">
                        Criar minha conta grátis
                    </button>
                    <a href="javascript:void(0)" onclick="abrirModal('modal-recuperar-senha')" style="margin-left:1rem; color:#3b82f6; text-decoration:underline;">Esqueceu sua senha?</a>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CADASTRO -->
    <div class="modal-overlay" id="modal-cadastro" style="display:none;">
        <div class="modal-box">
            <div class="modal-left">
                <h2>Criar minha conta</h2>
                <p>É grátis e rápido! Comece a aprender hoje mesmo na nossa plataforma.</p>
            </div>
            <div class="modal-right">
                <button type="button" class="modal-close" onclick="fecharModal('modal-cadastro')" title="Fechar">&times;</button>
                <h3>Criar minha conta</h3>
                <p class="modal-subtitle" style="font-size:0.85rem; color:#64748b; margin-bottom:1.2rem;">Preencha seus dados para se cadastrar</p>

                <form onsubmit="fazerCadastro(event)">
                    <div class="form-group">
                        <label>Seu Nome Completo *</label>
                        <input type="text" name="nome" placeholder="Ex: Maria Silva" required>
                    </div>
                    <div class="form-group">
                        <label>Seu E-mail *</label>
                        <input type="email" name="email" placeholder="seu@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Telefone / WhatsApp (Opcional)</label>
                        <input type="tel" name="telefone" placeholder="(11) 99999-9999">
                    </div>
                    <div class="form-group">
                        <label>Crie uma Senha *</label>
                        <input type="password" name="senha" placeholder="Mínimo 6 caracteres" required minlength="6">
                    </div>
                    <button type="submit" class="btn-submit">Criar minha conta</button>
                </form>

                <div style="text-align:center; margin-top:1rem; padding-top:1rem; border-top:1px solid #e2e8f0;">
                    <p style="font-size:0.85rem; color:#64748b;">Já tem conta?</p>
                    <button type="button" class="btn-secondary-link" style="border:none; cursor:pointer;" onclick="fecharModal('modal-cadastro'); abrirModal('modal-login')">
                        Entrar agora
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL RECUPERAR SENHA -->
    <div class="modal-overlay" id="modal-recuperar-senha" style="display:none;">
        <div class="modal-box">
            <div class="modal-left">
                <h2>Recuperar senha</h2>
                <p>Informe seu e-mail para receber um link de redefinição de senha.</p>
            </div>
            <div class="modal-right">
                <button type="button" class="modal-close" onclick="fecharModal('modal-recuperar-senha')" title="Fechar">&times;</button>
                <h3>Recuperar senha</h3>
                <p class="modal-subtitle" style="font-size:0.85rem; color:#64748b; margin-bottom:1.2rem;">Digite seu e-mail</p>
                
                <form onsubmit="fazerRecuperarSenha(event)">
                    <div class="form-group">
                        <label for="email-recuperar">E-mail</label>
                        <input type="email" id="email-recuperar" name="email" placeholder="seu@email.com" required>
                    </div>
                    <button type="submit" class="btn-submit">Enviar link de redefinição</button>
                </form>
            </div>
        </div>
    </div>

    <div id="toast-container" class="toast-container"></div>`;

    document.body.insertAdjacentHTML('beforeend', modaisHTML);
}

// ==========================================================================
// FUNÇÕES AUXILIARES DE NAVEGAÇÃO
// ==========================================================================

function executarBuscaNav() {
    const input = document.getElementById('input-busca-nav');
    if (input && input.value.trim() !== '') {
        const metaTag = document.querySelector('meta[name=base-path]');
        const prefixo = metaTag ? metaTag.content : '../';
        window.location.href = `${prefixo}html/cursos.html?q=` + encodeURIComponent(input.value.trim());
    }
}