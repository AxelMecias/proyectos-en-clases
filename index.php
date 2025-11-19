<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        #animacion {
            border: 2px solid black;
            margin-top: 20px;
            padding: 10px;
            color: #c5d120ff;
            background-color: #6741eeff;
        }
    </style>
</head>

<body>

    <label for="texto">Texto</label>
    <input type="text" id="texto"/>

    <label for="backgroundcolor">Color de fondo</label>
    <input type="color" id="backgroundcolor">

    <div id="animacion"></div>

    <script>
        let cajaTexto = document.getElementById("texto");
        let divAnimacion = document.getElementById("animacion");
        let backgroundcolor = document.getElementById("backgroundcolor");

        backgroundcolor.addEventListener("change", () => {
            divAnimacion.style.backgroundColor = backgroundcolor.value;
        });

        cajaTexto.addEventListener("keydown", () => {
            divAnimacion.innerHTML = cajaTexto.value;
        });
    </script>

</body>
</html>
