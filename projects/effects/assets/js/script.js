function rain() {
    let cloud = document.querySelector('.cloud');
    let e = document.createElement('div');
    
    // Genera un valor aleatorio para la posición horizontal (izquierda) del elemento
    let left = Math.floor(Math.random() * 300);

    // La gota siempre comienza desde la parte superior de la nube
    let top = -50;

    // Genera un valor aleatorio para el ancho del elemento
    let width = Math.random() * 5;

    // Genera un valor aleatorio para la altura del elemento dentro de un rango más estrecho
    let height = Math.random() * 20; // Ajusta el rango según tus preferencias
    
    // Genera un valor aleatorio para la duración de la animación del elemento
    let duration = Math.random() * 0.5;
    
    // Añade la clase 'drop' al elemento recién creado
    e.classList.add('drop');
    
    // Añade el elemento al elemento con la clase 'cloud'
    cloud.appendChild(e);
    
    // Establece la posición izquierda del elemento según el valor aleatorio generado
    e.style.left = left + 'px';
    
    // Establece la posición superior del elemento inicialmente desde la parte superior de la nube
    e.style.top = top + 'px';
    
    // Establece el ancho del elemento según el valor aleatorio generado
    e.style.width = 1 + width + 'px';
    
    // Establece la altura del elemento según el valor aleatorio generado
    e.style.height = 0.5 + height + 'px';
    
    // Establece la duración de la animación del elemento según el valor aleatorio generado
    e.style.animationDuration = 1 + duration + 's';
    
        // Programa una función para eliminar el elemento cuando alcanza cierta posición vertical
        let maxHeight = 100; // Ajusta esta altura según tus preferencias
        let expanding = false;
        let intervalId = setInterval(function () {
            if (top < maxHeight && !expanding) {
                top += 1; // Ajusta la velocidad de caída según tus preferencias
                e.style.top = top + 'px';
            } else {
                expanding = true;
                initialHeight += 0.2; // Ajusta la velocidad de expansión según tus preferencias
                e.style.height = initialHeight + 'px';
            }
    
            // Verifica si la gota ha alcanzado la altura máxima y se expande
            if (top >= maxHeight && expanding) {
                clearInterval(intervalId); // Detiene el intervalo de actualización
                
                // Elimina la gota después de cierto tiempo (3 segundos en este caso)
                setTimeout(function () {
                    cloud.removeChild(e);
                }, 500);
            }
    
            // Elimina la gota de inmediato si alcanza la parte inferior
            if (top >= maxHeight) {
                cloud.removeChild(e);
                clearInterval(intervalId); // Detiene el intervalo de actualización
            }
        }, 10); // Ajusta el intervalo de actualización según tus preferencias
    }
    
    // Programa la ejecución repetida de la función rain cada 100 milisegundos
    setInterval(function () {
        rain();
    }, 100);