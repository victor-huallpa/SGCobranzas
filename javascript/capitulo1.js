// alert("hola");
//variables
string = "cadena de texto";
number1 = 45;//numeros ya sean enteros o decimales
booleano = true; // se cosndidera al 0 y 1 esto con traducido a verdadero y false
recipiente = "PEDRO";

// var, let y const son tipos de variables
var num = 45;//tiene un alcanse globable, este se  puede modificar su valor, se puede inicializar despues
let numb = 45;//este puede trabajar solo dentro de un bloque, este puede modificar su valor, se puede inicializar despues
const number = 45;// es una constante, su valor nunca puede cambiar su valor, y asu ves tiene que ser inicializada siempre.
//para declarar una varible simplemente declaramos su alacance y con esta tambien la inicializamos
//cuando no colocamos el valor a la varible significa que no esta inicializada y te arroja el tipo de datos undefine
//

//hoisting, es la manera como se ejecuta el codigo en diferentes partes
let num1 = 2, num2 ="hola"; //de esta manera declaras el tipo de variable y sus valores iniciales

let num3 = 15;//es variable vacia diferente a no tener un valor
// alert(num1 + num3);

// let nombre = prompt("hola que haces?");


//OPERADORES de asignancion
let numero1 = 45; // igual
numero1 -= 3 ;//restar
numero1 +=3;//sumar
numero1 /= 2 ;//dividir
numero1 %= 3; //resto
numero1 *= 2; //multiplicar
numero1 **=2; //exponencializacion
 //operadores de Aritmeticos
 //son eperaciones que se realizan con las variables como sumar restar dividir elevar al exponente y demas

 //concatenacion
 //-strings "+"
 saludo = "hola pedro";
 pregunta = " ¿como estas?";
 frase = saludo + pregunta;

num10 = 8;
num11 = 7;
fra = num10 + num11; //los valores se suan porque jsvascript identificaque son string y lo que hace es sumar con el contatenacion y le da ele mismo valor a la variblae fra int
fra1 = "" + num10 + num11;//en este caso la variable se vuelve estring por la asignacion que le dimos comillas vacias
num12 = "12";
num13 = 56;
fra2 = num12.concat(num13);// en este metodo concat es de  cadena por ende si o si debe haber una cadena de texto en las variables
num14 = "me rasque la espalda";
num15 = "soy " + num14 + " estoy caminando";


num16 = `hola ${num14 + num12} ${num13} veces
"soy vech" 'donde estas?'`; // con esta forma de concatenacion "bactis" es mas usual y recomendable ya que te deja usar dentro de ella tanto como comillas simples y dobles, tambien en este caso las varibales simplemente se apilan emves de realizarse operaciones a menso que los hagas dentro de los contenedores de las variables "ten en cuenta el tipo de variables que se realiza la operacion."

codigo = `
<div>
    <h2> hola bb</h2>
</div>`;//como se observa el backtips se puede utilizar para etiquetas html.
fra10 = "hola soy 'vech'";//en este caso se usa comillas simplen dentro de la variable, lo cual ya no nos permite usar comillas dobles devido a que el string se esta aislando con las comillas dobles.
fra11 = 'hola soy "vech"';//en este caso se esta usando comillas simples para agrupar el string, lo cual nos permite usar comillas simples dentro de esta variable para mostrar.
// de sta froma se realiza un escape para el uso de comillas simples o dobles dependiendo de lo que quieras usar segun tu neesidad o simplemente usa backticks

//OPERADORES INTERMEDIOS

//--Operadores de comparacion
//--
let num21 = 22;
let num22 = 13;
let comp = num22 == num21;// este es un comparador, donde compara si las variables son iguales "no en el sentido de que 22 = 22, si no en el sentido de que si contien lo mismo, 22 == '22'" devolviendo un balor boleano "true or false"
let comp1 = num21 != num22;// en este operador de la misma manera estamos comparando, pero en este caso estamos comparadndo si ambas variables son distintas, y dependiendo si son distintas o no estes devolveran un valor buleano "true o false".
let texto = "texto 1";
let texto2 = "texto 2";

let comp2 = num21 === num22;// en este caso la comparacion de igualdad 'estrictamente igual' es mas estricta ya que ahora si importa el tipo de variable que sea, un strig es diferente de un int, 22 !="22" esto son diferentes por ende votara false

let comp3 = num21 !== num22;// en este  caso verifica si es estrictamente diferente tanto en tipo de variable como en el contenido de la variable. dando como resultado "true o false"
let comp4 = num21 < num22;//este ferifica si el contenido la variable es menor "<" a la segunda variable dando como resultado "true o false"
let comp5 = num21 > num22;//este verifica si el contenido de la primera variable es mayor '>' a la segunda varible dando como resultado "true o false"
let comp6 = num21 <= num22;//este verifica si la primera variables es meno o igual "<=" a la segunda variable dando como resultado "true o false"
let comp7 = num21 >= num22;//este verifica si la primera variable es mayor o igual ">=" a la segunda variable dando como resultado "true o false"

//--operadres logicos
//---los operadores logico solo funcionan con valores boleando caso sea difernte o queiras colocar strin o int estos actuan diferente.
let text = 45;
let text1 = 12;
let text2 = 15;
let text3 = 12;
let text4 = 23;
let afirm1 = text != text1;
let afirm2 = text >= text1;
let ejer = !(text != text1 || text2 === text3) && (text3 >= text4 && text4 < text) ;

let compa1 = afirm1 || afirm2;// en este caso el operador logio "|| siginica 'o'" simplemente evalua si uno de las dos variables es verdadera para devolver true caso contrario devuelve false
let compa2 = afirm1 && afirm2;//el operador logico "&& 'y'" verifica si ambas variables son verdaderas si es haci devuelve "true" caso contrario devuelve "false"
let compa3 = !afirm1;//en este caso revierte su valor boleano, si es true devuelve false, si es false devuelve true.

//CAMEL CASE
//-- Esto significa que la primera letra de un bombre que colocamos en minuscula y si despues teine nombre otro significado se coloca en mayusacula ejemplo "variUno"

//CONDICIONALES 
//-- es la accion que se realiza para realizar segun la validacion
//--bloque {}
//---la forma en que se crea la arquitectura de las condicionales es la sigueinte, esta estructura se puede repetir varias veces dependiendo de lo que quieras evaluar.
if(false){//en esta parte es donde se incia la condicional con un "if", este se ejecutara dependiendo del valor boleano que tome si es "false" no ejecuta lo que esta dentro bloque y pasa a la siguiente condicional, en caso sea el valor voleano "true" este se ejecuta todo lo que lleva dentro del bloque y despues terminado la accion sige su camino sin nada mas que evaluar.
    alert("hola");
}
else if(false){//en este caso si el if tiene el valor false se pasa a esta consdicional "else if" y de la misma manera que en el if se evalua su balor boleando y segun este se ejecuta, esta condicionala se puede colocar tantas veces sea neceasrio para evaluar accion a comparacion del if
    document.write(ejer);
}
else{//esta condicional no requiere del valor boleano, devido a que este ejecuta el bloque que contiene automaticamente si el "if" o "else if" no cumplen con su condicional y toman el valor boleano true, esta condicional es el final de las condicionales por ende solo puede colocarse una vez ya sea despues del "if" o "else if"
    alert("tu nombre es otro");
}


