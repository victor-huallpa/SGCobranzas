<?php include('../others/header.php') ?>
<script src="../assets/js/addlink.js"></script>
<script src="../assets/js/listlink.js"></script>
<main>
    <div class="input">
        <input type="text" placeholder="ingrece link de la iamgen izquierda" id="imgD" >
        <input type="text" placeholder="ingrece link de la iamgen derrecha" id="imgI">
        <button onclick="addImg()">Agregar imagenes</button>
    </div>

    <div class="imgBx">
        <img src="../assets/imgs/gatito1.jpeg" alt="photo 1" id="imgDer">
        <img src="../assets/imgs/gatito2.jpeg" alt="photo 2" id="imgIzq">
    </div>
        <div class="link">
        <button onclick="toglist1">mostrar lista1</button>
        <button onclick="toglist2">mostrar lista2</button>
        <div class="list links" id="listLinks1">
        <ul id='listL1' onclick='selectE1(event)'><li>hola</li><li>hola</li><li>hola</li></ul>
        </div>
        <p>elemento seleccionado: <span id="eleS1"></span></p>
        <div class="list links" id="listLinks2"></div>
        <p>elemento seleccionado: <span id="eleS2"></span></p>

    </div>
</main>
<?php include('../others/footer.php')?>