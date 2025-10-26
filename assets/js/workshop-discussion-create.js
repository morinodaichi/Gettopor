/* ==========================================================================
   VERSALLES RPG - WORKSHOP-DISCUSSION-CREATE.JS (Floating Label Fix)
   
   Controla manualmente a classe 'active' no form-group do textarea
   para garantir o comportamento correto do label flutuante.
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    // Seleciona especificamente o textarea dentro do formulário de criação de discussão
    const discussionTextarea = document.querySelector('#discussion-create-form #body_content');
    
    // Verifica se o textarea existe na página
    if (discussionTextarea) {
        // Encontra o elemento pai '.form-group'
        const formGroup = discussionTextarea.closest('.form-group');

        if (formGroup) {
            // Função para verificar e aplicar a classe 'active'
            const checkLabelState = () => {
                // Adiciona 'active' se o textarea tiver foco OU se tiver algum valor
                if (document.activeElement === discussionTextarea || discussionTextarea.value.trim() !== '') {
                    formGroup.classList.add('active');
                } else {
                    formGroup.classList.remove('active');
                }
            };

            // Adiciona listeners para os eventos relevantes
            discussionTextarea.addEventListener('focus', checkLabelState);
            discussionTextarea.addEventListener('blur', checkLabelState);
            discussionTextarea.addEventListener('input', checkLabelState);

            // Verifica o estado inicial (caso a página seja recarregada com texto já presente)
            checkLabelState();
        }
    }
});