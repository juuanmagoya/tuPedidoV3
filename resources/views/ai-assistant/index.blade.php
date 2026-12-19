
@extends('layouts.app')

@section('title', 'Asistente IA - TuPedido')

@section('content')
<div class="space-y-6">

    {{-- Encabezado --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-2xl">🤖</span>
                <h1 class="text-2xl font-semibold text-[#F3EAE0]">
                    Asistente inteligente
                </h1>
            </div>

            <p class="text-sm text-[#A99A8D] mt-1">
                Analiza tu negocio y obtén respuestas en tiempo real.
            </p>
        </div>

        <div class="flex items-center gap-2 text-sm text-[#A99A8D]">
            <span class="relative flex h-2.5 w-2.5">
                <span class="absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-50 animate-ping"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
            </span>
            Asistente disponible
        </div>
    </div>

    {{-- Contenedor del chat --}}
    <div class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden shadow-xl">

        {{-- Cabecera --}}
        <div class="flex items-center justify-between gap-3 p-4 sm:p-5 border-b border-[#393029]">

            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl bg-[#3A3029] border border-[#393029] flex items-center justify-center text-xl shrink-0">
                    🤖
                </div>

                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-[#F3EAE0]">
                        Chat con el asistente
                    </h2>

                    <p class="text-xs text-[#A99A8D] mt-1">
                        Inventario, pedidos, compras y producción.
                    </p>
                </div>
            </div>

            <button
                type="button"
                id="clearChatButton"
                class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs sm:text-sm text-red-400 hover:bg-red-500/10 transition shrink-0"
            >
                <span>🗑️</span>
                <span class="hidden sm:inline">Limpiar chat</span>
            </button>
        </div>

        {{-- Mensajes --}}
        <div
            id="chatMessages"
            role="log"
            aria-live="polite"
            aria-label="Conversación con el asistente"
            class="h-[450px] sm:h-[520px] overflow-y-auto p-4 sm:p-6 space-y-5 bg-[#241F1B]"
        >

            {{-- Mensaje inicial --}}
            <div id="welcomeMessage" class="flex justify-start animate-fadeIn">
                <div class="flex items-start gap-3 max-w-2xl">

                    <div class="w-9 h-9 rounded-xl bg-[#3A3029] flex items-center justify-center text-lg shrink-0">
                        🤖
                    </div>

                    <div class="bg-[#2D2621] border border-[#393029] rounded-2xl rounded-tl-sm px-4 py-3">
                        <p class="text-sm font-semibold text-[#D99A55] mb-2">
                            Asistente IA
                        </p>

                        <p class="text-sm text-[#F3EAE0] leading-relaxed">
                            ¡Hola! Soy tu asistente inteligente de TuPedido.
                        </p>

                        <p class="text-sm text-[#A99A8D] mt-2 leading-relaxed">
                            Puedo ayudarte a analizar la información de tu panadería,
                            consultar el inventario, revisar pedidos, evaluar compras
                            y conocer el estado de la producción.
                        </p>

                        <p class="text-sm text-[#F3EAE0] mt-3">
                            ¿Qué necesitas saber?
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Preguntas sugeridas --}}
        <div class="px-4 sm:px-6 pt-4 pb-3 bg-[#2D2621] border-t border-[#393029]">

            <p class="text-xs font-semibold text-[#A99A8D] uppercase tracking-wider mb-3">
                Preguntas sugeridas
            </p>

            <div class="flex flex-wrap gap-2">

                <button
                    type="button"
                    class="quick-question px-3 py-2 rounded-lg border border-[#514237] text-xs text-[#DCC6B2] hover:bg-[#3A3029] hover:border-[#D99A55] transition"
                >
                    ¿Cómo está el inventario?
                </button>

                <button
                    type="button"
                    class="quick-question px-3 py-2 rounded-lg border border-[#514237] text-xs text-[#DCC6B2] hover:bg-[#3A3029] hover:border-[#D99A55] transition"
                >
                    ¿Qué pedidos están pendientes?
                </button>

                <button
                    type="button"
                    class="quick-question px-3 py-2 rounded-lg border border-[#514237] text-xs text-[#DCC6B2] hover:bg-[#3A3029] hover:border-[#D99A55] transition"
                >
                    ¿Cómo va la producción?
                </button>

                <button
                    type="button"
                    class="quick-question px-3 py-2 rounded-lg border border-[#514237] text-xs text-[#DCC6B2] hover:bg-[#3A3029] hover:border-[#D99A55] transition"
                >
                    ¿Qué compras debería realizar?
                </button>

            </div>
        </div>

        {{-- Formulario --}}
        <div class="p-4 sm:p-5 bg-[#2D2621]">

            <form id="chatForm" class="flex items-end gap-2 sm:gap-3">
                @csrf

                <div class="flex-1 min-w-0">
                    <input
                        type="text"
                        id="questionInput"
                        name="question"
                        placeholder="Escribe tu pregunta..."
                        autocomplete="off"
                        maxlength="2000"
                        required
                        class="w-full bg-[#3A3029] border border-[#514237] text-[#F3EAE0] placeholder-[#A99A8D] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#D99A55] focus:ring-1 focus:ring-[#D99A55]/30 transition"
                    >

                    <p class="text-[10px] text-[#8D8075] mt-2 ml-1">
                        Presiona Enter para enviar tu pregunta.
                    </p>
                </div>

                <button
                    type="submit"
                    id="sendButton"
                    class="h-[46px] px-5 sm:px-6 rounded-xl bg-[#B96745] hover:bg-[#C77955] disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-semibold transition flex items-center justify-center gap-2 shrink-0"
                >
                    <span id="sendButtonText">Enviar</span>
                    <span id="sendButtonIcon">➤</span>
                </button>
            </form>

            <p class="text-center text-[10px] text-[#8D8075] mt-3">
                Las respuestas se generan mediante inteligencia artificial.
                Verifica los datos importantes en el sistema.
            </p>
        </div>
    </div>
</div>


{{-- Estilos --}}
<style>
    /* =========================================
       ANIMACIONES
    ========================================= */

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeIn {
        animation: fadeIn 0.25s ease-out;
    }

    @keyframes typing {
        0%, 60%, 100% {
            opacity: 0.3;
            transform: translateY(0);
        }

        30% {
            opacity: 1;
            transform: translateY(-4px);
        }
    }

    .typing-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #D99A55;
        animation: typing 1.2s infinite ease-in-out;
    }

    .typing-dot:nth-child(2) {
        animation-delay: 0.2s;
    }

    .typing-dot:nth-child(3) {
        animation-delay: 0.4s;
    }


    /* =========================================
       SCROLL DEL CHAT
    ========================================= */

    #chatMessages {
        scroll-behavior: smooth;
        scrollbar-width: thin;
        scrollbar-color: #66503E #241F1B;
    }

    #chatMessages::-webkit-scrollbar {
        width: 6px;
    }

    #chatMessages::-webkit-scrollbar-track {
        background: #241F1B;
    }

    #chatMessages::-webkit-scrollbar-thumb {
        background: #514237;
        border-radius: 10px;
    }

    #chatMessages::-webkit-scrollbar-thumb:hover {
        background: #80664F;
    }


    /* =========================================
       BURBUJAS DE MENSAJES
    ========================================= */

    .message-bubble {
        max-width: min(90%, 850px);
        min-width: 0;
    }

    .ai-response {
        color: #F3EAE0;
        font-size: 0.875rem;
        line-height: 1.75;
        overflow-wrap: anywhere;
        min-width: 0;
    }


    /* =========================================
       PÁRRAFOS
    ========================================= */

    .ai-response p {
        margin: 0.75rem 0;
    }

    .ai-response p:first-child {
        margin-top: 0;
    }

    .ai-response p:last-child {
        margin-bottom: 0;
    }


    /* =========================================
       TEXTOS DESTACADOS
    ========================================= */

    .ai-response strong,
    .ai-response b {
        color: #D99A55;
        font-weight: 700;
    }

    .ai-response em,
    .ai-response i {
        color: #DCC6B2;
    }


    /* =========================================
       TÍTULOS
    ========================================= */

    .ai-response h1,
    .ai-response h2,
    .ai-response h3,
    .ai-response h4 {
        color: #D99A55;
        font-weight: 700;
        line-height: 1.4;
    }

    .ai-response h1 {
        font-size: 1.2rem;
        margin: 1.5rem 0 0.75rem;
    }

    .ai-response h2 {
        font-size: 1.1rem;
        margin: 1.35rem 0 0.65rem;
        padding-bottom: 0.4rem;
        border-bottom: 1px solid #514237;
    }

    .ai-response h3 {
        font-size: 0.98rem;
        margin: 1.15rem 0 0.5rem;
    }

    .ai-response h4 {
        font-size: 0.9rem;
        margin: 1rem 0 0.5rem;
    }


    /* =========================================
       LISTAS
    ========================================= */

    .ai-response ul,
    .ai-response ol {
        padding-left: 1.5rem;
        margin: 0.85rem 0;
    }

    .ai-response ul {
        list-style: disc;
    }

    .ai-response ol {
        list-style: decimal;
    }

    .ai-response li {
        margin: 0.4rem 0;
        padding-left: 0.2rem;
    }

    .ai-response li::marker {
        color: #D99A55;
        font-weight: 600;
    }

    .ai-response li > ul,
    .ai-response li > ol {
        margin: 0.35rem 0;
    }


    /* =========================================
       TABLAS
    ========================================= */

    .ai-response .table-container {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        margin: 1.25rem 0;
        border: 1px solid #514237;
        border-radius: 0.85rem;
        background: #241F1B;
        scrollbar-width: thin;
        scrollbar-color: #66503E #241F1B;
        -webkit-overflow-scrolling: touch;
    }

    .ai-response .table-container::-webkit-scrollbar {
        height: 6px;
    }

    .ai-response .table-container::-webkit-scrollbar-track {
        background: #241F1B;
    }

    .ai-response .table-container::-webkit-scrollbar-thumb {
        background: #514237;
        border-radius: 10px;
    }

    .ai-response table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.8rem;
        min-width: 580px;
    }

    .ai-response thead {
        background: #3A3029;
    }

    .ai-response th {
        padding: 0.9rem 1rem;
        color: #D99A55;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #66503E;
    }

    .ai-response td {
        padding: 0.8rem 1rem;
        color: #F3EAE0;
        border-bottom: 1px solid #393029;
        vertical-align: middle;
        white-space: normal;
    }

    .ai-response tbody tr:nth-child(even) {
        background: #302822;
    }

    .ai-response tbody tr:hover {
        background: #3A3029;
        transition: background 0.15s ease;
    }

    .ai-response tbody tr:last-child td {
        border-bottom: none;
    }

    .ai-response td strong {
        color: #D99A55;
    }


    /* =========================================
       CITAS Y OBSERVACIONES
    ========================================= */

    .ai-response blockquote {
        border-left: 3px solid #D99A55;
        padding: 0.85rem 1rem;
        margin: 1rem 0;
        background: #3A3029;
        color: #DCC6B2;
        border-radius: 0 0.65rem 0.65rem 0;
    }

    .ai-response blockquote p {
        margin: 0.25rem 0;
    }


    /* =========================================
       CÓDIGO
    ========================================= */

    .ai-response code {
        background: #241F1B;
        color: #D99A55;
        padding: 0.2rem 0.4rem;
        border: 1px solid #393029;
        border-radius: 4px;
        font-size: 0.85em;
        overflow-wrap: anywhere;
    }

    .ai-response pre {
        background: #241F1B;
        padding: 1rem;
        border: 1px solid #393029;
        border-radius: 0.75rem;
        overflow-x: auto;
        margin: 1rem 0;
    }

    .ai-response pre code {
        padding: 0;
        background: transparent;
        border: none;
        border-radius: 0;
        color: #DCC6B2;
    }


    /* =========================================
       SEPARADORES Y ENLACES
    ========================================= */

    .ai-response hr {
        border: 0;
        border-top: 1px solid #514237;
        margin: 1.25rem 0;
    }

    .ai-response a {
        color: #D99A55;
        text-decoration: underline;
        text-underline-offset: 3px;
        transition: color 0.2s ease;
    }

    .ai-response a:hover {
        color: #F0B979;
    }


    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 640px) {
        .message-bubble {
            max-width: 96%;
        }

        .ai-response {
            font-size: 0.825rem;
            line-height: 1.7;
        }

        .ai-response h1 {
            font-size: 1.05rem;
        }

        .ai-response h2 {
            font-size: 0.98rem;
        }

        .ai-response h3 {
            font-size: 0.9rem;
        }

        .ai-response .table-container {
            margin: 1rem -0.25rem;
            width: calc(100% + 0.5rem);
            border-radius: 0.65rem;
        }

        .ai-response table {
            font-size: 0.75rem;
            min-width: 520px;
        }

        .ai-response th,
        .ai-response td {
            padding: 0.65rem 0.75rem;
        }

        .ai-response pre {
            padding: 0.75rem;
        }
    }

    /* Respetar preferencias de movimiento reducido. */
    @media (prefers-reduced-motion: reduce) {
        .animate-fadeIn,
        .typing-dot {
            animation: none;
        }

        #chatMessages {
            scroll-behavior: auto;
        }
    }
</style>


{{-- Lógica del chatbot --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('chatForm');
    const input = document.getElementById('questionInput');
    const messages = document.getElementById('chatMessages');
    const sendButton = document.getElementById('sendButton');
    const sendButtonText = document.getElementById('sendButtonText');
    const sendButtonIcon = document.getElementById('sendButtonIcon');
    const clearChatButton = document.getElementById('clearChatButton');
    const quickQuestions = document.querySelectorAll('.quick-question');

    if (!form || !input || !messages || !sendButton) {
        console.error('No se pudieron inicializar los elementos del chatbot.');
        return;
    }

    if (!window.marked || !window.DOMPurify) {
        console.error('No se encontraron las librerías Marked.js o DOMPurify.');
        addMessage(
            'No se pudieron cargar las herramientas de formato. Recarga la página e inténtalo nuevamente.',
            'error'
        );
        return;
    }

    let isSending = false;

    const welcomeMessage = document.getElementById('welcomeMessage');

    /**
     * Normaliza y convierte Markdown a HTML seguro.
     */
    function formatResponse(response) {
        let markdown = String(response ?? '');

        // Normalizar saltos de línea.
        markdown = markdown
            .replace(/\r\n/g, '\n')
            .replace(/\r/g, '\n');

        // Eliminar envoltorios HTML antiguos.
        markdown = markdown
            .replace(/^<div class=['"]text-gray-300['"]>\s*/i, '')
            .replace(/\s*<\/div>\s*$/i, '');

        // Corregir barras verticales escapadas.
        markdown = markdown.replace(/\\\|/g, '|');

        // Corregir guiones escapados al inicio de una lista.
        markdown = markdown.replace(/^(\s*)\\-/gm, '$1-');

        // Corregir saltos de línea escapados.
        markdown = markdown.replace(/\\\s*\n/g, '\n');

        // Eliminar caracteres de escape innecesarios antes de Markdown.
        markdown = markdown.replace(/\\([*_#])/g, '$1');

        // Eliminar espacios excesivos sin destruir la estructura.
        markdown = markdown.replace(/\n{3,}/g, '\n\n');

        // Convertir Markdown a HTML.
        const html = window.marked.parse(markdown, {
            gfm: true,
            breaks: true
        });

        // Sanitizar el HTML.
        const safeHtml = window.DOMPurify.sanitize(html);

        // Crear contenedor temporal.
        const container = document.createElement('div');
        container.innerHTML = safeHtml;

        // Envolver las tablas para permitir desplazamiento horizontal.
        container.querySelectorAll('table').forEach(function (table) {
            const wrapper = document.createElement('div');

            wrapper.className = 'table-container';

            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        });

        return container.innerHTML;
    }
    /**
     * Desplaza la conversación hacia el último mensaje.
     */
    function scrollToBottom() {
        messages.scrollTop = messages.scrollHeight;
    }

    /**
     * Agrega un mensaje al chat.
     */
    function addMessage(message, type = 'assistant') {
        const wrapper = document.createElement('div');

        wrapper.className = `flex ${
            type === 'user' ? 'justify-end' : 'justify-start'
        } animate-fadeIn`;

        const bubble = document.createElement('div');
        bubble.className = 'message-bubble';

        if (type === 'user') {
            const content = document.createElement('div');
            content.className = 'bg-[#B96745] rounded-2xl rounded-tr-sm px-4 py-3';

            const header = document.createElement('div');
            header.className = 'flex items-center justify-end gap-2 mb-1';

            const label = document.createElement('span');
            label.className = 'text-xs font-semibold text-white/80';
            label.textContent = 'Tú';

            const icon = document.createElement('span');
            icon.textContent = '👤';

            header.append(label, icon);

            const text = document.createElement('p');
            text.className = 'text-sm text-white leading-relaxed whitespace-pre-wrap break-words';
            text.textContent = message;

            content.append(header, text);
            bubble.appendChild(content);

        } else if (type === 'error') {
            const content = document.createElement('div');
            content.className = 'bg-red-950/30 border border-red-900/60 rounded-2xl rounded-tl-sm px-4 py-3';

            const header = document.createElement('div');
            header.className = 'flex items-center gap-2 mb-1';

            const icon = document.createElement('span');
            icon.textContent = '⚠️';

            const label = document.createElement('span');
            label.className = 'text-xs font-semibold text-red-400';
            label.textContent = 'No se pudo procesar la consulta';

            header.append(icon, label);

            const text = document.createElement('p');
            text.className = 'text-sm text-red-300 leading-relaxed break-words';
            text.textContent = message;

            content.append(header, text);
            bubble.appendChild(content);

        } else {
            const row = document.createElement('div');
            row.className = 'flex items-start gap-2 sm:gap-3';

            const icon = document.createElement('div');
            icon.className = 'w-9 h-9 rounded-xl bg-[#3A3029] border border-[#514237] flex items-center justify-center text-lg shrink-0';
            icon.textContent = '🤖';

            const content = document.createElement('div');
            content.className = 'bg-[#2D2621] border border-[#393029] rounded-2xl rounded-tl-sm px-4 py-3 min-w-0 flex-1';

            const label = document.createElement('p');
            label.className = 'text-xs font-semibold text-[#D99A55] mb-2';
            label.textContent = 'Asistente IA';

            const response = document.createElement('div');
            response.className = 'ai-response';
            response.innerHTML = formatResponse(message);

            content.append(label, response);
            row.append(icon, content);
            bubble.appendChild(row);
        }

        wrapper.appendChild(bubble);
        messages.appendChild(wrapper);

        scrollToBottom();
    }

    /**
     * Muestra el indicador de escritura.
     */
    function showTypingIndicator() {
        const wrapper = document.createElement('div');

        wrapper.id = 'typingIndicator';
        wrapper.className = 'flex justify-start animate-fadeIn';

        wrapper.innerHTML = `
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#3A3029] border border-[#514237] flex items-center justify-center text-lg shrink-0">
                    🤖
                </div>

                <div class="bg-[#2D2621] border border-[#393029] rounded-2xl rounded-tl-sm px-4 py-3">
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-[#A99A8D]">
                            El asistente está escribiendo
                        </span>

                        <div class="flex items-center gap-1">
                            <span class="typing-dot"></span>
                            <span class="typing-dot"></span>
                            <span class="typing-dot"></span>
                        </div>
                    </div>
                </div>
            </div>
        `;

        messages.appendChild(wrapper);
        scrollToBottom();
    }

    /**
     * Elimina el indicador de escritura.
     */
    function removeTypingIndicator() {
        document.getElementById('typingIndicator')?.remove();
    }

    /**
     * Controla el estado del formulario.
     */
    function setLoading(loading) {
        isSending = loading;

        input.disabled = loading;
        sendButton.disabled = loading;

        sendButtonText.textContent = loading ? 'Enviando' : 'Enviar';
        sendButtonIcon.textContent = loading ? '⏳' : '➤';
    }

    /**
     * Envía la pregunta al backend.
     */
    async function sendMessage(question = null) {
        if (isSending) return;

        const currentQuestion = String(question ?? input.value).trim();

        if (!currentQuestion) return;

        if (currentQuestion.length > 2000) {
            addMessage(
                'La pregunta no puede superar los 2000 caracteres.',
                'error'
            );
            return;
        }

        setLoading(true);

        addMessage(currentQuestion, 'user');

        input.value = '';

        showTypingIndicator();

        const token = document.querySelector('meta[name="csrf-token"]')?.content
            || '{{ csrf_token() }}';

        try {
            const response = await fetch('{{ route("ai-assistant.ask") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    question: currentQuestion,
                    format: 'html'
                })
            });

            const data = await response.json();

            removeTypingIndicator();

            if (!response.ok || !data.success) {
                const errorMessage = data.error
                    || data.message
                    || 'Ocurrió un error al procesar tu pregunta.';

                addMessage(errorMessage, 'error');
                return;
            }

            const answer = data.data?.response;

            if (!answer) {
                addMessage(
                    'No se recibió una respuesta del asistente.',
                    'error'
                );
                return;
            }

            addMessage(answer, 'assistant');

        } catch (error) {
            removeTypingIndicator();

            console.error('Error en el chatbot:', error);

            addMessage(
                'No fue posible conectar con el servidor. Verifica tu conexión e inténtalo nuevamente.',
                'error'
            );

        } finally {
            removeTypingIndicator();
            setLoading(false);
            input.focus();
        }
    }

    /**
     * Envío del formulario.
     */
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        sendMessage();
    });

    /**
     * Preguntas sugeridas.
     */
    quickQuestions.forEach(function (button) {
        button.addEventListener('click', function () {
            sendMessage(this.textContent.trim());
        });
    });

    /**
     * Limpiar conversación.
     */
    clearChatButton.addEventListener('click', function () {
        if (isSending) return;

        if (!confirm('¿Estás seguro de que deseas limpiar la conversación?')) {
            return;
        }

        messages.innerHTML = '';

        if (welcomeMessage) {
            messages.appendChild(welcomeMessage);
        }

        scrollToBottom();
    });

    console.log('Chatbot de TuPedido inicializado correctamente.');
});
</script>
@endsection
