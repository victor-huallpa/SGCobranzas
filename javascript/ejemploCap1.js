//utilisa lo aprendido en la clase uno para realizar un programa donde se evaluen operacines matematicas, segun la evalucion debe vandar un mensaje de alerta

//variables nuemricas
let numero1 = 45, numero2 = 15, numero3 = 26, numero4 = 2;
//variables de texto "string"
let mensaje = "hola el resultado es:", mensaje2 = "algo salio mal", mensaje3 = "gracias y adios";
//variables resultado "vacias"
let suma, resta, multiplicacion, divicion, resto,exponente;
//variables para operadores de comparacion y logicos
let comparacion1, comparacion2,comparacion3, comparacion4;
let logi1, logi2

//operaciones aritmeticas
suma = numero2 + numero1 + numero3;
resta = numero1 - numero2 - numero3;
multiplicacion = numero1 * numero2 * numero3;
divicion = numero1 / numero2;
resto = numero1 % numero3; 
exponente = numero2 ** numero4;

//operacion logicas y de comparacion
comparacion1 = suma < exponente;
comparacion2 = numero1 > suma;
comparacion3 = multiplicacion != divicion;
comparacion4 = exponente <= multiplicacion;

logi1 = (comparacion1 || comparacion4) && ((!(comparacion3 && !comparacion1) || (comparacion2 || comparacion1))&&(comparacion3 && !(comparacion3 || comparacion1)));

logi2 = !((comparacion1 || comparacion3)&&(!(comparacion4 || comparacion1)&&(!comparacion2 || comparacion4))) || (!comparacion3 && comparacion4);


//variables de mensaje
let men1, men2;
//evaluando condicionales 
if (logi1){
    men1 = `hola ingresaste a esta parte del codigo <br/> ${mensaje} ${suma}`;
    document.write(men1);
}
else if (!logi2) {
    men2 = `${mensaje2} <br/> te puedo mostrar ${mensaje} ${exponente}`;
    document.write(men2);
}
else{
    document.write(mensaje3);
}