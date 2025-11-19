<html>
<head>
    <meta charset="UTF-8">
    <title>Formulario de Números</title>
</head>

<body>

<h2>Formulario para sumar 3 números</h2>

<form>
    <label>Numero 1:</label>
    <input type="number" id="num1"><br><br>

    <label>Numero 2:</label>
    <input type="number" id="num2"><br><br>

    <label>Numero 3:</label>
    <input type="number" id="num3"><br><br>

    <button type="button" onclick="sumar()">Calcular</button>
</form>

<script>
function sumar() {
    let n1 = Number(document.getElementById("num1").value);
    let n2 = Number(document.getElementById("num2").value);
    let n3 = Number(document.getElementById("num3").value);

    let total = n1 + n2 + n3;

    alert("La suma es: " + total);
}
</script>

</body>
</html>
