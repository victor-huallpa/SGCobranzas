// Define el modelo de regresión lineal
const model = tf.sequential();
model.add(tf.layers.dense({inputShape: [3], units: 1}));

// Compila el modelo
model.compile({optimizer: 'sgd', loss: 'meanSquaredError'});

// Función para calcular el precio del departamento
function calcularPrecio() {
    // Obtener los valores de las entradas de usuario
    var area = parseFloat(document.getElementById("area").value);
    var bedrooms = parseInt(document.getElementById("bedrooms").value);
    var bathrooms = parseInt(document.getElementById("bathrooms").value);

    // Normaliza los valores de entrada
    var input = tf.tensor2d([[area / 1000, bedrooms / 10, bathrooms / 10]]);

    // Realiza la predicción utilizando el modelo entrenado
    var output = model.predict(input);

    // Mostrar el resultado
    output.data().then(prediction => {
        mostrarResultado(prediction[0]);
    });
}

// Función para mostrar el resultado en la página
function mostrarResultado(precio) {
    var outputElement = document.getElementById("output");
    outputElement.innerHTML = "<strong>Precio estimado del departamento:</strong> $" + precio.toFixed(2);
}
