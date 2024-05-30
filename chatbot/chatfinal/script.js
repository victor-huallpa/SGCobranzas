const agradecimientos = [
    "gracias",
    "muchas gracias",
    "te lo agradezco",
    "agradecido",
    "gracias por tu ayuda",
    "te agradezco mucho",
    "mil gracias",
    "gracias por todo",
    "gracias por la información"
];
const respuestasAgradecimientos = [
    "¡De nada! Estoy aquí para ayudarte en lo que necesites.",
    "¡No hay de qué! Si tienes más preguntas, no dudes en preguntar.",
    "¡Por supuesto! Si necesitas más ayuda, estoy aquí para ti.",
    "¡Me alegra poder ayudarte!",
    "¡No hay problema! Siempre estoy disponible para asistirte.",
    "¡Agradezco tus palabras! Si tienes más consultas, no dudes en hacerlas."
];
const saludos = [
    "hola",
    "buen dia",
    "buenos dias",
    "buenas tardes",
    "buenas noches",
    "cómo estás",
    "qué tal",
    "saludo",
    "quien eres"
  ];
const respuestasSaludos = [
    "Hola, soy EcoTe, asistente de ventas de EcotTec, empresa encargada en venta de laptops en diferentes marcas y modelos. ¿En qué puedo ayudarte hoy?",
    "¡Hola! Soy EcoTe, asistente de ventas de EcotTec. ¿En qué puedo asistirte?",
    "Hola, bienvenido. Soy EcoTe, asistente de ventas de EcotTec. ¿Cómo puedo ayudarte?",
    "¡Buenos días! Soy EcoTe, asistente de ventas de EcotTec. ¿Cómo puedo ayudarte?",
    "¡Hola! Soy EcoTe, asistente de ventas de EcotTec. ¿En qué puedo ayudarte hoy?"
];
const despedidas = [
    "adios",
    "hasta luego",
    "nos vemos",
    "que tengas un buen dia",
    "hasta pronto",
    "chao",
    "hasta la vista",
    "hasta mañana",
    "suerte"
];
const respuestasDespedida = [
    "¡Adiós! Estoy aquí si necesitas algo más.",
    "Hasta luego. No dudes en volver si tienes más consultas.",
    "Nos vemos. Siempre puedes contar conmigo para cualquier ayuda que necesites.",
    "¡Hasta luego! Que tengas un buen día.",
    "Adiós, que tengas un día maravilloso."
];
const palabras_clave = [
    "laptop",
    "computadora",
    "portátil",
    "notebook",
    "precio",
    "presupuesto",
    "costo",
    "hp",
    "hewlett packard",
    "dell",
    "lenovo",
    "thinkpad",
    "ideapad",
    "legion",
    "yoga",
    "alienware",
    "inspiron",
    "latitude",
    "xps",
    "pavilion",
    "omen",
    "spectre",
    "ordenador"
]
const modelosPorMarca = {
    "hp": ["pavilion", "omen", "spectre"],
    "dell": ["inspiron", "alienware", "latitude", "xps"],
    "lenovo": ["thinkpad", "ideapad", "legion", "yoga"]
};
const modelosInfo = {
    "hp": {
        "pavilion": {
            "precio": "$800 - $1200",
            "ram": "8 GB - 16 GB",
            "procesador": "Intel Core i5 - i7",
            "tarjeta_grafica": "Intel HD Graphics o Nvidia GeForce MX250",
            "pantalla": "14 pulgadas - 15.6 pulgadas",
            "caracteristicas": "Perfecta para uso doméstico y multimedia."
        },
        "omen": {
            "precio": "$1200 - $2500",
            "ram": "16 GB - 32 GB",
            "procesador": "Intel Core i7 - i9",
            "tarjeta_grafica": "Nvidia GeForce GTX o RTX",
            "pantalla": "15.6 pulgadas - 17.3 pulgadas",
            "caracteristicas": "Diseñada para juegos de alto rendimiento y tareas exigentes."
        },
        "spectre": {
            "precio": "$1500 - $3000",
            "ram": "16 GB - 64 GB",
            "procesador": "Intel Core i7 - i9",
            "tarjeta_grafica": "Nvidia GeForce GTX o RTX",
            "pantalla": "13.3 pulgadas - 15.6 pulgadas",
            "caracteristicas": "Elegante y potente, ideal para usuarios profesionales y creativos."
        }
    },
    "dell": {
        "inspiron": {
            "precio": "$700 - $1500",
            "ram": "8 GB - 16 GB",
            "procesador": "Intel Core i3 - i7",
            "tarjeta_grafica": "Intel UHD Graphics o Nvidia GeForce MX130",
            "pantalla": "13.3 pulgadas - 15.6 pulgadas",
            "caracteristicas": "Ideal para tareas diarias y multitarea."
        },
        "alienware": {
            "precio": "$1500 - $4000",
            "ram": "16 GB - 64 GB",
            "procesador": "Intel Core i7 - i9",
            "tarjeta_grafica": "Nvidia GeForce RTX o AMD Radeon RX",
            "pantalla": "15.6 pulgadas - 17.3 pulgadas",
            "caracteristicas": "La mejor opción para jugadores entusiastas y profesionales creativos."
        },
        "latitude": {
            "precio": "$800 - $2000",
            "ram": "8 GB - 32 GB",
            "procesador": "Intel Core i5 - i7",
            "tarjeta_grafica": "Intel UHD Graphics o AMD Radeon",
            "pantalla": "14 pulgadas - 15.6 pulgadas",
            "caracteristicas": "Ideal para profesionales en movimiento y negocios."
        },
        "xps": {
            "precio": "$1000 - $3000",
            "ram": "16 GB - 64 GB",
            "procesador": "Intel Core i7 - i9",
            "tarjeta_grafica": "Nvidia GeForce GTX o RTX",
            "pantalla": "13.3 pulgadas - 15.6 pulgadas",
            "caracteristicas": "Diseñada para usuarios exigentes y creativos."
        },
    },
    "lenovo": {
        "thinkpad": {
            "precio": "$900 - $2000",
            "ram": "8 GB - 32 GB",
            "procesador": "Intel Core i5 - i7",
            "tarjeta_grafica": "Intel UHD Graphics o Nvidia GeForce MX",
            "pantalla": "14 pulgadas - 15.6 pulgadas",
            "caracteristicas": "Diseñada para uso empresarial y productividad."
        },
        "ideapad": {
            "precio": "$500 - $1200",
            "ram": "4 GB - 16 GB",
            "procesador": "Intel Core i3 - i5",
            "tarjeta_grafica": "Intel UHD Graphics o AMD Radeon",
            "pantalla": "13.3 pulgadas - 15.6 pulgadas",
            "caracteristicas": "Ideal para uso doméstico y estudiantil."
        },
        "legion": {
            "precio": "$1000 - $2500",
            "ram": "8 GB - 32 GB",
            "procesador": "Intel Core i5 - i7",
            "tarjeta_grafica": "Nvidia GeForce GTX o RTX",
            "pantalla": "15.6 pulgadas - 17.3 pulgadas",
            "caracteristicas": "Diseñada para juegos y rendimiento de alta gama."
        },
        "yoga": {
            "precio": "$800 - $1500",
            "ram": "8 GB - 16 GB",
            "procesador": "Intel Core i5 - i7",
            "tarjeta_grafica": "Intel UHD Graphics o Nvidia GeForce MX",
            "pantalla": "13.3 pulgadas - 15.6 pulgadas",
            "caracteristicas": "Convertible y versátil, perfecta para usuarios móviles y creativos."
        },
    }
};
const palabras_clave_dedican = [
    "venta",
    "venden",
    "marcas",
    "modelos",
    "EcoTec",
    "especializada",
    "ofrecer",
    "amplia",
    "selección",
    "calidad",
    "reconocidas",
    "clientes"
];
const respuestasDedican = [
    "Somos EcoTec, una empresa especializada en la venta de laptops de diversas marcas y modelos.",
    "EcoTec se dedica a la venta de laptops de diferentes marcas y modelos.",
    "En EcoTec nos dedicamos a ofrecer una amplia selección de laptops de varias marcas y modelos.",
    "Nuestro enfoque en EcoTec es proporcionar laptops de calidad de marcas reconocidas.",
    "EcoTec ofrece una amplia gama de laptops para satisfacer las necesidades de nuestros clientes."
];
const palabras_clave_ubicacion = [
    "ubicacion",
    "direccion",
    "ubican",
    "direcciones",
    "direccion",
    "dirección",
    "sucursal",
    "sucursales",
    "tienda",
    "tiendas",
    "local",
    "locales",
    "oficina",
    "oficinas",
    "EcoTec",
    "ciudad",
    "ciudades",
    "país",
    "países",
    "eres",
    "donde",
    "son"
];
const respuestasUbicacion = [
    "EcoTec tiene presencia en varias ciudades importantes del Perú. Nuestra sede principal está ubicada en Jr. Lurdes N° 4500, al costado de Plaza Vea, en la ciudad de Lima. Además, contamos con sucursales en Tacna, Arequipa, Puno y Cusco. Para obtener más detalles sobre nuestras ubicaciones y horarios de atención, te invitamos a visitar nuestro sitio web o contactarnos directamente.",
    "En EcoTec, nos complace ofrecer nuestros servicios en diferentes regiones del Perú. Nuestra sede principal se encuentra en Jr. Lurdes N° 4500, al costado de Plaza Vea, en Lima. También tenemos sucursales en Tacna, Arequipa, Puno y Cusco, para brindarles a nuestros clientes una atención más cercana y conveniente. Si necesitas más información sobre nuestras ubicaciones o productos, no dudes en comunicarte con nosotros."
];

const chatBox = document.getElementById('chat-box');
const userInput = document.getElementById('user-input');
const audio = document.getElementById('audio');


function sendMessage() {
    const userMessage = userInput.value;
    addMessage(userMessage, 'user');
    generateResponse(userMessage);
    userInput.value = '';
}

function addMessage(message, sender) {
    const messageElement = document.createElement('div');
    messageElement.classList.add('message', sender);
    messageElement.innerText = message;
    chatBox.appendChild(messageElement);
    chatBox.scrollTop = chatBox.scrollHeight; // Scroll to bottom
    
    // Reproducir el mensaje por voz si es una respuesta del bot
    if (sender === 'bot') {
        speakMessage(message);
    }
}
function speakMessage(message) {
    const utterance = new SpeechSynthesisUtterance(message);
    utterance.lang = 'es-ES'; // Establecer el idioma de la voz
    utterance.volume = 1; // Volumen completo
    utterance.rate = 1; // Velocidad normal
    utterance.pitch = 1; // Tono normal
    speechSynthesis.speak(utterance);
}

function generateResponse(userMessage) {
    const palabraEncontrada = palabras_clave.some(palabra => userMessage.toLowerCase().includes(palabra));
    const salu = saludos.some(frase => userMessage.toLowerCase().includes(frase));
    const agradecimiento = agradecimientos.some(frase => userMessage.toLowerCase().includes(frase));
    const despedida = despedidas.some(frase => userMessage.toLowerCase().includes(frase));
    const dedicados = palabras_clave_dedican.some(frase => userMessage.toLowerCase().includes(frase));
    const ubicacion = palabras_clave_ubicacion.some(frase => userMessage.toLowerCase().includes(frase));


    // Generar respuesta coherente
    let response;
    if (salu) {
        // Saludo aleatorio
        const randomSaludo = respuestasSaludos[Math.floor(Math.random() * respuestasSaludos.length)];
        addMessage(randomSaludo, 'bot');
    }else if(palabraEncontrada) {
        response = generateLaptopResponse(userMessage.toLowerCase());
    }else if (agradecimiento) {
        // Respuesta aleatoria de agradecimiento
        const randomAgradecimiento = respuestasAgradecimientos[Math.floor(Math.random() * respuestasAgradecimientos.length)];
        addMessage(randomAgradecimiento, 'bot');
        return;
    } else if (despedida) {
        // Respuesta aleatoria de despedida
        const randomDespedida = respuestasDespedida[Math.floor(Math.random() * respuestasDespedida.length)];
        addMessage(randomDespedida, 'bot');
        return;
    } else if (ubicacion) {
        // Respuesta aleatoria de despedida
        const randomUbicaicon = respuestasUbicacion[Math.floor(Math.random() * respuestasUbicacion.length)];
        addMessage(randomUbicaicon, 'bot');
        return;
    } else if (dedicados) {
        // Respuesta aleatoria de despedida
        const randomDedicados = respuestasDedican[Math.floor(Math.random() * respuestasDedican.length)];
        addMessage(randomDedicados, 'bot');
        return;
    }else {
        response = generateGenericResponse();
    }

    addMessage(response, 'bot');
}
function generateLaptopResponse(userMessage) {
    let response = '';

    // Verificar si el mensaje del usuario contiene un modelo de laptop específico
    for (const marca in modelosPorMarca) {
        for (const modelo of modelosPorMarca[marca]) {
            if (userMessage.toLowerCase().includes(modelo)) {
                const modeloInfo = modelosInfo[marca][modelo];
                response = `Información sobre el modelo ${modelo.toUpperCase()} de ${marca.toUpperCase()}:\n`;
                response += `Precio: ${modeloInfo.precio}\n`;
                response += `RAM: ${modeloInfo.ram}\n`;
                response += `Procesador: ${modeloInfo.procesador}\n`;
                response += `Tarjeta gráfica: ${modeloInfo.tarjeta_grafica}\n`;
                response += `Pantalla: ${modeloInfo.pantalla}\n`;
                response += `Características adicionales: ${modeloInfo.caracteristicas}\n`;
                return response;
            }
        }
    }

    // Verificar si el mensaje del usuario menciona una marca de laptop
    for (const marca in modelosPorMarca) {
        if (userMessage.toLowerCase().includes(marca)) {
            const modelosMarca = modelosPorMarca[marca];
            response = `En laptops ${marca.toUpperCase()} tenemos los siguientes modelos:\n`;
            modelosMarca.forEach((modelo, index) => {
                response += `${index + 1}. ${modelo}\n`;
            });
            return response;
        }
    }

    // Si no se encuentra un modelo o marca específica, responder de manera genérica
    if (userMessage.includes('laptop') || userMessage.includes('computadora') || userMessage.includes('portátil') || userMessage.includes('notebook') || userMessage.includes('ordenador')) {
        response = 'Nuestras laptops están disponibles en las siguientes marcas y modelos:\n';
        for (const marca in modelosPorMarca) {
            response += `Marca ${marca.toUpperCase()}:\nModelos\n`;
            modelosPorMarca[marca].forEach((modelo, index) => {
                response += `${index + 1}. ${modelo}\n`;
            });
        }
    } else if (userMessage.includes('recomendacion') || userMessage.includes('mejor')) {
        response = 'La mejor laptop para ti dependerá de tus necesidades y presupuesto. ¿Tienes alguna preferencia en términos de marca, presupuesto o uso previsto?';
    } else if (userMessage.includes('precio')) {
        // Respuesta para preguntas sobre precios
        response = 'Los precios de nuestras laptops varían dependiendo del modelo y las especificaciones. ¿Tienes alguna preferencia de marca o modelo en mente?';
    } else {
        response = 'Lo siento, no entendí tu pregunta. ¿Puedes ser más específico o intentar formularla de otra manera?';
    }

    return response;
}



function generateGenericResponse() {
    const respues = 'Lo siento! No podemos ayudarte con eso en estos momentos.';
    addMessage(respues, 'bot');    

    const randomSaludo = respuestasSaludos[Math.floor(Math.random() * respuestasSaludos.length)];
    addMessage(randomSaludo, 'bot');
    
}

function recordAudio() {
    if ('SpeechRecognition' in window || 'webkitSpeechRecognition' in window) {
        const recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
        recognition.lang = 'es-ES';
        recognition.start();

        recognition.onresult = function(event) {
            const transcript = event.results[0][0].transcript;
            userInput.value = transcript;
            sendMessage();
        };

        recognition.onend = function() {
            console.log('Reconocimiento de voz terminado.');
        };
    } else {
        alert('El reconocimiento de voz no es compatible con este navegador.');
    }
}

userInput.addEventListener('keypress', function(event) {
    if (event.key === 'Enter') {
        sendMessage();
    }
});