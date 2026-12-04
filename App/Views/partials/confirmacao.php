<?php
/**
 * Janela de confirmação (substitui o confirm() do navegador).
 *
 * É aberta pelo public/assets/js/app.js quando um formulário com
 * data-confirmar é enviado. Exemplo:
 *
 *   <form method="post" action="..."
 *         data-confirmar="A marca será excluída."
 *         data-confirmar-titulo="Excluir marca"
 *         data-confirmar-botao="Excluir">
 */
?>
<dialog id="dialogo-confirmacao" aria-labelledby="dialogo-confirmacao-titulo"
        class="m-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-xl bg-white p-0 shadow-xl backdrop:bg-slate-900/50">
    <div class="flex items-start gap-4 p-6">
        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-rose-100 text-rose-600">
            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
            </svg>
        </span>
        <div class="min-w-0">
            <h2 id="dialogo-confirmacao-titulo" data-confirmacao-titulo class="text-base font-semibold text-slate-900"></h2>
            <p data-confirmacao-mensagem class="mt-1 text-sm break-words text-slate-600"></p>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">
        <button type="button" data-confirmacao-cancelar class="btn btn-secundario">Cancelar</button>
        <button type="button" data-confirmacao-confirmar class="btn btn-perigo"></button>
    </div>
</dialog>
