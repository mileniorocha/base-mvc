/*
 * JavaScript da aplicação.
 * Fica em arquivo separado (e não em <script> dentro do HTML) por causa da
 * Content-Security-Policy, que bloqueia scripts inline.
 */

// Abre/fecha o menu no celular
document.querySelectorAll('[data-menu-toggle]').forEach((botao) => {
    botao.addEventListener('click', () => {
        const menu = document.getElementById(botao.dataset.menuToggle);
        const aberto = menu.classList.toggle('hidden') === false;
        botao.setAttribute('aria-expanded', aberto);
    });
});

// Mensagens: botão fechar e sumiço automático (exceto erros)
document.querySelectorAll('[data-mensagem]').forEach((mensagem) => {
    const fechar = () => {
        mensagem.classList.add('opacity-0', '-translate-y-2');
        setTimeout(() => mensagem.remove(), 300);
    };

    mensagem.querySelector('[data-fechar]')?.addEventListener('click', fechar);

    if (mensagem.dataset.autoFechar) {
        setTimeout(fechar, 6000);
    }
});

// Janela de confirmação antes de enviar formulários perigosos (ex.: excluir)
// Uso: <form data-confirmar="Mensagem" data-confirmar-titulo="Título" data-confirmar-botao="Excluir">
// A janela fica em App/Views/partials/confirmacao.php
const dialogo = document.getElementById('dialogo-confirmacao');

if (dialogo) {
    const titulo = dialogo.querySelector('[data-confirmacao-titulo]');
    const mensagem = dialogo.querySelector('[data-confirmacao-mensagem]');
    const botaoCancelar = dialogo.querySelector('[data-confirmacao-cancelar]');
    const botaoConfirmar = dialogo.querySelector('[data-confirmacao-confirmar]');
    let formularioPendente = null;

    document.querySelectorAll('form[data-confirmar]').forEach((formulario) => {
        formulario.addEventListener('submit', (evento) => {
            evento.preventDefault();
            formularioPendente = formulario;

            // textContent (e não innerHTML) evita que o texto seja interpretado como HTML
            titulo.textContent = formulario.dataset.confirmarTitulo || 'Confirmar ação';
            mensagem.textContent = formulario.dataset.confirmar;
            botaoConfirmar.textContent = formulario.dataset.confirmarBotao || 'Confirmar';

            dialogo.showModal();
            botaoCancelar.focus(); // o foco começa no botão seguro
        });
    });

    botaoCancelar.addEventListener('click', () => dialogo.close());

    botaoConfirmar.addEventListener('click', () => {
        dialogo.close();
        formularioPendente?.submit(); // submit() não dispara o evento de novo
    });

    // Clicar fora da janela (no fundo escuro) também cancela
    dialogo.addEventListener('click', (evento) => {
        if (evento.target === dialogo) {
            dialogo.close();
        }
    });
}

// Mostrar/ocultar senha
document.querySelectorAll('[data-mostrar-senha]').forEach((botao) => {
    botao.addEventListener('click', () => {
        const campo = document.getElementById(botao.dataset.mostrarSenha);
        const mostrar = campo.type === 'password';
        campo.type = mostrar ? 'text' : 'password';
        botao.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');
        botao.classList.toggle('text-primaria-600', mostrar);
    });
});
