<?php
// ==========================================================================
// VERSALLES RPG - A ÁGORA (Criar Nova Discussão na Oficina) (v3)
// ==========================================================================

// --- 1. BOOTSTRAP, AUTENTICAÇÃO E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Iniciar Nova Discussão';
// Ordem de carregamento segura: Núcleo -> Guarda -> Header
require_once 'core/bootstrap.php';
require_once 'core/auth_guard.php'; 
require_once 'core/header.php'; // Carrega o header, que já tem o $currentUser

?>

<div class="upload-container">
    <header class="page-header">
        <h1 class="page-title">Iniciar Discussão</h1>
        <p class="page-subtitle">Compartilhe suas ideias ou tire suas dúvidas com a comunidade.</p>
    </header>

    <form id="discussion-create-form" class="upload-form-grid" method="post"> <div class="upload-widget">
            <div class="widget-header"><h2>Categorização</h2></div>
            <div class="widget-body">
                
                <p class="upload-instructions" style="margin-bottom: 2rem;">
                    Selecione o sistema e a categoria corretos para ajudar outros aventureiros a encontrar seu tópico.
                </p>

                <div class="select-group" style="margin-bottom: 2rem;">
                     <label for="system" style="font-size: 0.9rem; color: var(--gray-whisper); display: block; margin-bottom: 0.5rem;">Sistema de Regras</label>
                     <select id="system" name="system" required>
                        <option value="" disabled selected>Selecione um Sistema</option>
                        <option value="Geral">Geral / Plataforma</option>
                        <option value="Versalles RPG">Versalles RPG</option>
                        <option value="Inseption RPG">Inseption RPG</option>
                        <option value="Contrato de Sangue">Contrato de Sangue</option>
                        <option value="Souls Of Abiss">Souls Of Abiss</option>
                        <option value="Cronofobia RPG">Cronofobia RPG</option>
                        <option value="Outros Sistemas">Outros Sistemas</option>
                    </select>
                </div>

                <div class="select-group">
                     <label for="category" style="font-size: 0.9rem; color: var(--gray-whisper); display: block; margin-bottom: 0.5rem;">Categoria do Tópico</label>
                     <select id="category" name="category" required>
                        <option value="" disabled selected>Selecione uma Categoria</option>
                        <option value="Dúvidas de Regras">Dúvidas de Regras</option>
                        <option value="Ideias de Aventuras">Ideias de Aventuras</option>
                        <option value="Homebrew & Criações">Homebrew & Criações</option>
                        <option value="Procurando Grupo (Discussão)">Procurando Grupo (Discussão)</option>
                        <option value="Feedback da Plataforma">Feedback da Plataforma</option>
                    </select>
                </div>

            </div>
        </div>

        <div class="upload-widget">
            <div class="widget-header"><h2>Conteúdo do Tópico</h2></div>
            <div class="widget-body">

                <div class="form-group">
                    <input type="text" id="title" name="title" required placeholder=" ">
                    <label for="title">Título do Tópico</label>
                </div>

                <div class="form-group">
                    <textarea id="body_content" name="body_content" rows="15" placeholder=" " required></textarea>
                    <label for="body_content">Escreva sua mensagem...</label>
                </div>
            </div>
        </div>

        <div class="upload-save-bar">
            <button type="submit" class="submit-button">Publicar Tópico</button>
        </div>
        
    </form>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>