///funciones para mostrar la lista de links agregados.
function toglist1(){
    var list1 = document.getElementById("listL1");
    list1.style.display = (list1-style.display === "none")? "block" : "none";
}
function toglist2(){
    var list2 = document.getElementById("listL2");
    list2.style.display = (list2-style.display === "none")? "block" : "none";
}

//funciones para los elementos seleccionados.
function selectE1 (event) {
    var elems1 = document.getElementById("eleS1");

    //obtenemos el elemento seleccionado.
    var elemento1 = event.target;

    //actualizamos el texto del elemento seleccionado
    elems1.textContent = elemento1.textContent;

    //acultamos la lista de link
    toglist1();
}
function selectE2 (event) {
    var elems2 = document.getElementById("eleS2");

    //obtenemos el elemento seleccionado.
    var elemento2 = event.target;

    //actualizamos el texto del elemento seleccionado
    elems2.textContent = elemento2.textContent;

    //acultamos la lista de link
    toglist2();
}