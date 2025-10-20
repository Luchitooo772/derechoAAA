<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Derecho Penal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        /* Variables y Reset Básico */
        :root {
            --color-principal: #3c3b37;    /* Gris Carbón / Marrón Oscuro (Profesional) */
            --color-fondo: #f5f5f5;       /* Gris Suave (Moderno) */
            --color-contenedor: #708b5e;  /* Verde Oliva (Formal/Legal) */
            --color-acento: #007bff;      /* Azul Clásico (Acabado de alta tecnología) */
            --color-secundario: #e59955;  /* Naranja Tostado para el Chatbot */
            --color-texto-claro: #ffffff;
            --color-texto-oscuro: #1e1e1e;
            --sombra-profunda: 0 8px 15px rgba(0, 0, 0, 0.2);
            --transicion-rapida: 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        /* Base */
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: var(--color-fondo);
            color: var(--color-texto-oscuro);
            line-height: 1.7; 
        }

        /* -------------------------------------- */
        /* 1. BARRA SUPERIOR Y MENÚ */
        /* -------------------------------------- */
        .barra-penal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 65px;
            background: var(--color-principal);
            color: var(--color-texto-claro);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            box-shadow: var(--sombra-profunda);
            z-index: 1000;
        }

        .barra-penal-texto {
            font-family: 'Lora', serif;
            font-size: 24px;
            font-weight: 700;
        }

        .menu-toggle {
            cursor: pointer;
            font-size: 28px;
            padding: 5px 10px;
            transition: transform var(--transicion-rapida);
            border-radius: 4px;
        }
        .menu-toggle:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .menu-desplegable {
            position: absolute;
            top: 65px; 
            right: 0; 
            background: var(--color-fondo);
            border: 1px solid #ddd;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            width: 300px;
            z-index: 990;
            transform: translateY(-10px);
            opacity: 0;
            visibility: hidden;
            transform-origin: top;
            transition: transform 0.4s ease-out, opacity 0.4s ease-out, visibility 0.4s;
        }
        .menu-desplegable.visible {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .menu-desplegable button {
            background: none;
            border: none;
            padding: 15px 20px;
            font-size: 16px;
            text-align: left;
            color: var(--color-texto-oscuro);
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s, padding-left 0.2s;
            border-bottom: 1px solid #eee;
            font-family: 'Roboto', sans-serif;
        }

        .menu-desplegable button:hover {
            background-color: #e6f2ff;
            color: var(--color-acento); 
            padding-left: 25px; 
        }

        /* -------------------------------------- */
        /* 2. CONTENIDO Y TIPOGRAFÍA */
        /* -------------------------------------- */
        .contenido {
            padding: 20px;
            margin-top: 65px;
            padding-bottom: 100px;
            min-height: calc(100vh - 65px);
        }

        .contenedor-info {
            max-width: 900px;
            margin: 2.5rem auto;
            padding: 40px;
            background: var(--color-contenedor);
            border-radius: 12px;
            box-shadow: var(--sombra-profunda);
            color: var(--color-texto-claro);
            transition: box-shadow 0.3s;
        }
        .contenedor-info:hover {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        h1, h2, h3 {
            font-family: 'Lora', serif;
            text-align: center;
            margin-top: 1.8rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        h2 {
            font-size: 28px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.3);
            padding-bottom: 8px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        p {
            font-family: 'Roboto', sans-serif;
            font-size: 17px;
            text-align: justify;
        }

        ul {
            margin-left: 2rem;
            list-style-type: '— '; 
            padding-left: 0;
        }
        
        li {
            margin-bottom: 0.7rem;
        }

        /* -------------------------------------- */
        /* 3. CHATBOT FLOTANTE */
        /* -------------------------------------- */

        .chatbot-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background-color: var(--color-secundario); 
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--sombra-profunda);
            cursor: pointer;
            font-size: 28px;
            z-index: 1010;
            transition: transform 0.3s ease, box-shadow 0.3s;
            animation: pulse 2s infinite; 
        }
        .chatbot-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(229, 153, 85, 0.3);
            animation: none;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(229, 153, 85, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(229, 153, 85, 0); }
            100% { box-shadow: 0 0 0 0 rgba(229, 153, 85, 0); }
        }

        .barra-chat {
            position: fixed;
            bottom: 100px;
            right: 30px;
            width: 350px;
            height: 480px;
            background: var(--color-fondo);
            border: 1px solid #ddd;
            border-radius: 12px;
            box-shadow: var(--sombra-profunda);
            display: flex;
            flex-direction: column;
            z-index: 1005;
            transform: translateY(20px);
            opacity: 0;
            visibility: hidden;
            transition: transform 0.5s ease-out, opacity 0.5s ease-out, visibility 0.5s;
        }
        .barra-chat.abierto {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .barra-chat__header {
            background-color: var(--color-acento); 
            color: var(--color-texto-claro);
            padding: 12px;
            font-weight: 500;
            font-size: 17px;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            text-align: center;
            font-family: 'Lora', serif;
        }

        .barra-chat__contenido {
            flex-grow: 1; 
            padding: 15px;
            overflow-y: auto; 
            font-size: 15px;
        }

        .barra-chat__input {
            padding: 15px;
            border-top: 1px solid #ddd;
            display: flex;
        }
        
        .barra-chat__input input[type="text"] {
            flex-grow: 1;
            padding: 12px 20px;
            border: 1px solid #ccc;
            border-radius: 25px;
            outline: none;
            font-size: 15px;
            transition: border-color 0.3s;
            font-family: 'Roboto', sans-serif;
        }
        .barra-chat__input input[type="text"]:focus {
            border-color: var(--color-acento);
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
        }

        /* -------------------------------------- */
        /* 4. RESPONSIVE (Móviles) */
        /* -------------------------------------- */
        @media (max-width: 768px) {
            .barra-penal-texto {
                font-size: 18px;
            }
            .contenedor-info {
                margin: 1.5rem 10px;
                padding: 20px;
            }

            .barra-chat {
                bottom: 0;
                right: 0;
                left: 0;
                width: 100%;
                height: 90vh;
                border-radius: 10px 10px 0 0;
                transform: translateY(100%); 
                transition: transform 0.5s ease-out;
            }
            .barra-chat.abierto {
                transform: translateY(0);
            }
            .chatbot-btn {
                bottom: 15px;
                right: 15px;
            }
        }
        
        /* ESTILOS DE BURBUJAS DE MENSAJE (Agregados en JS antes, ahora en CSS para mejor práctica) */
        .mensaje {
            margin-bottom: 10px;
            display: flex;
        }
        .mensaje p {
            padding: 10px 15px;
            border-radius: 18px;
            max-width: 85%;
            line-height: 1.4;
            font-size: 14px;
            margin: 0;
        }
        .mensaje-usuario {
            justify-content: flex-end; /* Alinea los mensajes del usuario a la derecha */
        }
        .mensaje-usuario p {
            background-color: var(--color-acento); /* Azul */
            color: var(--color-texto-claro);
            border-bottom-right-radius: 4px; /* Hace la esquina inferior derecha afilada */
        }
        .mensaje-bot {
            justify-content: flex-start; /* Alinea los mensajes del bot a la izquierda */
        }
        .mensaje-bot p {
            background-color: #e0e0e0; /* Gris claro */
            color: var(--color-texto-oscuro);
            border-bottom-left-radius: 4px; /* Hace la esquina inferior izquierda afilada */
        }
    </style>
</head>
<body>

    <header class="barra-penal">
        <div class="barra-penal-texto">@yield('header_title', 'Derecho Penal Argentino')</div>
        
        <div class="menu-toggle" id="menu-toggle">≡</div>
        
        <div class="menu-desplegable" id="menu-desplegable">
            <button onclick="window.location.href='{{ url('/') }}'">
                🏠 Inicio
            </button>
            <button onclick="window.location.href='{{ route('conceptos') }}'">
                Conceptos Fundamentales
            </button>
            <button onclick="window.location.href='{{ route('clasificacion') }}'">
                El Código Penal y los Tipos de Delitos
            </button>
            <button onclick="window.location.href='{{ route('proceso') }}'">
                El Proceso Penal y las Denuncias
            </button>
            <button onclick="window.location.href='{{ route('adicional') }}'">
                Clasificaciones Adicionales y Ejemplos
            </button>
            <button onclick="window.location.href='{{ route('sistema') }}'">
                Críticas y Desafíos
            </button>
        </div>
    </header>

    <main class="contenido">
        @yield('content')
    </main>

    <div class="chatbot-btn" id="chatbot-btn">
        🤖
    </div>

    <div class="barra-chat" id="barra-chat">
        <div class="barra-chat__header">Asistente Legal IA</div>
        
        <div class="barra-chat__contenido">
            <p class="mensaje-bot"><p>¡Hola! Soy tu asistente legal. Por favor, realiza tu consulta. (Recuerda que no sustituyo la opinión de un abogado).</p></p>
        </div>

        <div class="barra-chat__input">
            <input type="text" placeholder="Escribe tu consulta..." />
        </div>
    </div>

    <script>
        // Lógica para el Menú Desplegable
        const menuToggle = document.getElementById('menu-toggle');
        const menuDesplegable = document.getElementById('menu-desplegable');

        menuToggle.addEventListener('click', () => {
            menuDesplegable.classList.toggle('visible');
        });

        // Cerrar menú si se hace clic fuera
        document.addEventListener('click', (e) => {
            if (!menuDesplegable.contains(e.target) && e.target !== menuToggle) {
                menuDesplegable.classList.remove('visible');
            }
        });

        // ----------------------------------------------------
        // Lógica para el CHATBOT (Simulación de Envío y Respuesta)
        // ----------------------------------------------------
        const chatbotBtn = document.getElementById('chatbot-btn');
        const barraChat = document.getElementById('barra-chat');
        const chatContenido = document.querySelector('.barra-chat__contenido');
        const chatInput = document.querySelector('.barra-chat__input input[type="text"]');

        // Función para agregar un mensaje al chat
        function agregarMensaje(texto, esUsuario = true) {
            const divMensaje = document.createElement('div');
            const clase = esUsuario ? 'mensaje-usuario' : 'mensaje-bot';
            
            divMensaje.className = 'mensaje ' + clase;
            divMensaje.innerHTML = `<p>${texto}</p>`;
            chatContenido.appendChild(divMensaje);

            // Hacer scroll al último mensaje
            chatContenido.scrollTop = chatContenido.scrollHeight;
        }

        // Función para manejar el envío (al presionar Enter)
        function manejarEnvio(event) {
            if (event.key === 'Enter') {
                const mensaje = chatInput.value.trim();
                
                if (mensaje !== '') {
                    // 1. Mostrar el mensaje del usuario
                    agregarMensaje(mensaje, true);
                    
                    // 2. Limpiar el input
                    chatInput.value = '';

                    // 3. Simular la respuesta del bot después de un breve retraso
                    setTimeout(() => {
                        let respuesta = 'Gracias por tu consulta. Actualmente, este es un demo de diseño. Si deseas implementar la funcionalidad real, deberás conectarlo a una API o a un backend de Laravel (como un modelo de IA).';
                        
                        if (mensaje.toLowerCase().includes('hola') || mensaje.toLowerCase().includes('buenas')) {
                            respuesta = '¡Hola! Me alegra que me escribas. ¿Tienes alguna pregunta sobre el Derecho Penal Argentino?';
                        } else if (mensaje.toLowerCase().includes('delito') || mensaje.toLowerCase().includes('pena')) {
                            respuesta = 'El concepto de delito en el Derecho Penal Argentino es complejo. Por favor, sé más específico sobre el concepto que te interesa.';
                        } else if (mensaje.toLowerCase().includes('abogado') || mensaje.toLowerCase().includes('contacto')) {
                            respuesta = 'Este es un chatbot de información general. Para asesoramiento legal, consulta siempre a un abogado matriculado.';
                        }
                        
                        agregarMensaje(respuesta, false);
                    }, 800);
                }
            }
        }
        
        // Asignar el evento al campo de texto
        chatInput.addEventListener('keydown', manejarEnvio);


        // Lógica para Abrir/Cerrar el Chatbot
        chatbotBtn.addEventListener('click', () => {
            const estaAbierto = barraChat.classList.toggle('abierto');
            chatbotBtn.innerHTML = estaAbierto ? '✖' : '🤖';
            if (estaAbierto) {
                chatInput.focus(); 
            }
        });
        
    </script>
</body>
</html>