// Datos de ejemplo para entrenar el modelo (puedes ajustar estos datos según tus necesidades)
const datosEntrenamiento = [
    { características: [4, 500, 0, 0], precio: 400 },
    { características: [8, 1000, 1, 0], precio: 800 },
    { características: [16, 1500, 2, 1], precio: 1200 },
    // Agrega más datos de entrenamiento según sea necesario
];

// Entrenar el modelo de regresión lineal
const modelo = entrenarModelo(datosEntrenamiento);

// Función para entrenar el modelo de regresión lineal
function entrenarModelo(datos) {
    // Extraer características y precios de los datos de entrenamiento
    const características = datos.map(d => d.características);
    const precios = datos.map(d => d.precio);

    // Crear y entrenar el modelo de regresión lineal
    const modelo = new ML.SimpleLinearRegression();
    modelo.fit(características, precios);

    return modelo;
}
function calcularPrecio() {
    // Obtener los valores de los campos
    var marca = document.getElementById("brand").value;
    var procesador = document.getElementById("processor").value;
    var ram = parseInt(document.getElementById("ram").value); // Convertir a número
    var almacenamiento = parseInt(document.getElementById("storage").value); // Convertir a número
    var placaMadre = document.getElementById("motherboard").value;
    var tarjetaGrafica = document.getElementById("gpu").value;
    var teclado = document.getElementById("keyboard").value;
    var mouse = document.getElementById("mouse").value;
    var pantalla = document.getElementById("screen").value;

    // Calcular el precio promedio en base a las características de la computadora
    var precioPromedio = predecirPrecio(marca, procesador, ram, almacenamiento, placaMadre, tarjetaGrafica, teclado, mouse, pantalla);

    // Mostrar el precio promedio en el elemento con el id "output"
    var outputElement = document.getElementById("output");
    outputElement.innerHTML = "<strong>Precio promedio:</strong> $" + precioPromedio.toFixed(2);
}


function predecirPrecio(marca, procesador, ram, almacenamiento, placaMadre, tarjetaGrafica, teclado, mouse, pantalla) {
    // Inicializar la suma total y el contador de características válidas
    var precioTotal = 0;
    var caracteristicasValidas = 0;

    // Obtener el precio de cada característica y sumarlo al precio total
    var precioMarca = getPrecioPorMarca(marca);
    if (precioMarca > 0) {
        precioTotal += precioMarca;
        caracteristicasValidas++;
    }

    var precioProcesador = getPrecioPorProcesador(procesador);
    if (precioProcesador > 0) {
        precioTotal += precioProcesador;
        caracteristicasValidas++;
    }

    var precioRam = getPrecioPorRAM(ram);
    if (precioRam > 0) {
        precioTotal += precioRam;
        caracteristicasValidas++;
    }

    var precioAlmacenamiento = getPrecioPorAlmacenamiento(almacenamiento);
    if (precioAlmacenamiento > 0) {
        precioTotal += precioAlmacenamiento;
        caracteristicasValidas++;
    }

    var precioPlacaMadre = getPrecioPorPlacaMadre(placaMadre);
    if (precioPlacaMadre > 0) {
        precioTotal += precioPlacaMadre;
        caracteristicasValidas++;
    }

    var precioTarjetaGrafica = getPrecioPorTarjetaGrafica(tarjetaGrafica);
    if (precioTarjetaGrafica > 0) {
        precioTotal += precioTarjetaGrafica;
        caracteristicasValidas++;
    }

    var precioTeclado = getPrecioPorTeclado(teclado);
    if (precioTeclado > 0) {
        precioTotal += precioTeclado;
        caracteristicasValidas++;
    }

    var precioMouse = getPrecioPorMouse(mouse);
    if (precioMouse > 0) {
        precioTotal += precioMouse;
        caracteristicasValidas++;
    }

    var precioPantalla = getPrecioPorPantalla(pantalla);
    if (precioPantalla > 0) {
        precioTotal += precioPantalla;
        caracteristicasValidas++;
    }

    // Calcular el precio promedio dividiendo la suma total por el número de características válidas
    var precioPromedio = caracteristicasValidas > 0 ? precioTotal / caracteristicasValidas : 0;

    return precioPromedio;
}


// Función para obtener el precio basado en la marca
function getPrecioPorMarca(marca) {
    // Definir los precios de las marcas
    const precios = {
        "HP": 500,    // Precio para HP
        "Dell": 600,  // Precio para Dell
        "Lenovo": 550 // Precio para Lenovo
        // Agregar más marcas si es necesario
    };

    // Verificar si la marca tiene un precio definido
    if (marca in precios) {
        return precios[marca];
    } else {
        // Si la marca no está en la lista, se asigna un precio base
        return 0; // Precio base para otras marcas desconocidas
    }
}


// Función para obtener el precio basado en el procesador
function getPrecioPorProcesador(procesador) {
    // Definir los precios de los procesadores
    const precios = {
        "Intel i3": 300,  // Precio para Intel i3
        "Intel i5": 400,  // Precio para Intel i5
        "Intel i7": 500   // Precio para Intel i7
        // Agregar más procesadores si es necesario
    };

    // Verificar si el procesador tiene un precio definido
    if (procesador in precios) {
        return precios[procesador];
    } else {
        // Si el procesador no está en la lista, se asigna un precio base
        return 0; // Precio base para otros procesadores desconocidos
    }
}
// Función para obtener el precio basado en la RAM
function getPrecioPorRAM(ram) {
    // Definir los precios de la RAM
    const precios = {
        "4": 100,   // Precio para 4GB de RAM
        "8": 150,   // Precio para 8GB de RAM
        "16": 250,  // Precio para 16GB de RAM
        "32": 400   // Precio para 32GB de RAM
    };

    // Verificar si la RAM tiene un precio definido
    if (ram in precios) {
        return precios[ram];
    } else {
        // Si la RAM no está en la lista, se asigna un precio base
        return 0; // Precio base para otras cantidades de RAM desconocidas
    }
}
// Función para obtener el precio basado en el almacenamiento
function getPrecioPorAlmacenamiento(almacenamiento) {
    // Generar un precio aleatorio por GB entre 5 y 10
    const precioPorGB = Math.random() * (10 - 5) + 5; // Genera un número aleatorio entre 5 (incluido) y 10 (excluido)

    // Calcular el precio total basado en la cantidad de almacenamiento ingresada
    return almacenamiento * precioPorGB;
}
// Función para obtener el precio basado en el tipo de placa madre
function getPrecioPorPlacaMadre(tipo) {
    // Definir los precios por tipo de placa madre
    const precios = {
        'Estándar': 100,
        'Gaming': 200,
        'Workstation': 300
    };

    // Devolver el precio correspondiente al tipo de placa madre
    return precios[tipo] || 0; // Si el tipo no está en la lista, devolver 0
}

// Función para obtener el precio basado en el tipo de tarjeta gráfica
function getPrecioPorTarjetaGrafica(tipo) {
    // Definir los precios por tipo de tarjeta gráfica
    const precios = {
        'Nvidia GTX 1650': 150,
        'Nvidia GTX 1660': 250,
        'Nvidia RTX 2060': 350
    };

    // Devolver el precio correspondiente al tipo de tarjeta gráfica
    return precios[tipo] || 0; // Si el tipo no está en la lista, devolver 0
}
// Función para obtener el precio basado en la inclusión del teclado
function getPrecioPorTeclado(incluido) {
    // Definir los precios por inclusión de teclado
    const precioIncluido = 50;
    const precioNoIncluido = 0;

    // Devolver el precio correspondiente a la inclusión del teclado
    return incluido === 'Incluido' ? precioIncluido : precioNoIncluido;
}
// Función para obtener el precio basado en la inclusión del mouse y el modelo seleccionado
function getPrecioPorMouse(incluido, modelo) {
    // Definir los precios por inclusión de mouse y por modelo
    const precioMouseIncluido = 30;
    const precioMouseNoIncluido = 0;
    const preciosModelos = {
        'Logitech G502': 50,
        'Razer DeathAdder': 60,
        'Corsair M65': 55
        // Agrega más modelos y precios según sea necesario
    };

    // Obtener el precio del mouse según la inclusión y el modelo seleccionado
    if (incluido === 'Incluido') {
        return precioMouseIncluido + (preciosModelos[modelo] || 0);
    } else {
        return precioMouseNoIncluido;
    }
}
// Función para obtener el precio basado en el tamaño de la pantalla seleccionado
function getPrecioPorPantalla(tamaño) {
    // Definir los precios por tamaño de pantalla
    const precios = {
        'Sin Pantalla': 0,
        '11.6 Pulgadas': 100,
        '13.3 Pulgadas': 120,
        '14 Pulgadas': 130,
        '15 Pulgadas': 140,
        '15.6 Pulgadas': 150,
        '17.3 Pulgadas': 170,
        '21.5 Pulgadas': 200
        // Agrega más tamaños y precios según sea necesario
    };

    // Obtener el precio de la pantalla según el tamaño seleccionado
    return precios[tamaño] || 0;
}

// Las demás funciones getPrecioPor* seguirían un patrón similar
// Implementa la lógica para asignar un precio a cada característica



