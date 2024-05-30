var linkImgI = [];
var linkImgD = [];

function addImg (){
    //tomamos los valores de las etiquetas input 
    var imgI = document.getElementById("imgI").value;
    var imgD = document.getElementById("imgD").value;

    //verificamos si lo que se esta introduciendo son valores vacios
    if (imgI !== "" && imgD !== ""){
        
        //verficamos si existe duplicidad en nustro array
        if (linkImgD.includes(imgD) || linkImgI.includes(imgI)){
            alert("existen valores iguales en los arrays ingrese otras imagenes");
            if (linkImgD.includes(imgD)){
            document.getElementById("imgD").value = "";

            }else{
            document.getElementById("imgI").value = "";
            }
            return; //detemos toda la funcion en caso de lso valores existan
        }
        else {
            // agregamos/añadimos a los arrays los valores
            linkImgI.push(imgI);
            linkImgD.push(imgD);

            //corrovoramos si esta agregandoce a lso arrays correctamente
            console.log(linkImgD);
            console.log(linkImgI);

            //modificamos las etiquetas imagenes con las nuevas urls
            var imgAnD = document.getElementById("imgDer");
            var imgAnI = document.getElementById("imgIzq");

            //modificamos el src
            imgAnD.src = imgD;
            imgAnI.src = imgI;

            //limpiamos las eqtiquetas input
            document.getElementById("imgI").value = "";
            document.getElementById("imgD").value = "";

            //actualizamos la lista de links
            updateLinkList();
        }

    }else {
        alert("lo siento no estas llenando todos los campos")
    }
}

function updateLinkList() {
    // Elementos div para las listas de enlaces
    var divLink1 = document.getElementById("listLinks1");
    var divLink2 = document.getElementById("listLinks2");

    // Construir el HTML para las listas de enlaces
    var conHTML1 = "<ul id='listL1' onclick='selectE1(event)'>";
    linkImgI.forEach(function (elemento) {
        conHTML1 += "<li>" + elemento + "</li>";
    });
    conHTML1 += "</ul>";

    var conHTML2 = "<ul id='listL2' onclick='selectE2(event)'>";
    linkImgD.forEach(function (elemento) {
        conHTML2 += "<li>" + elemento + "</li>";
    });
    conHTML2 += "</ul>";

    // Asignar el contenido HTML a los elementos
    divLink1.innerHTML = conHTML1;
    divLink2.innerHTML = conHTML2;
}



