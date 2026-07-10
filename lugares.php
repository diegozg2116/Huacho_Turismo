<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lugares Turísticos de Huacho</title>

    <link rel="stylesheet" href="estilos.css">

    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:wght@400;600&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

<!-- =======================
     MENÚ LATERAL
======================== -->

<div class="sidebar">

    <div class="menu-logo">
        <img src="logo.png" alt="Logo">
    </div>

    <ul>
        <li><a href="index.php">🏠 Inicio</a></li>
        <li><a href="lugares.php">📍 Lugares Turísticos</a></li>
        <li><a href="propuestas.php">📋 Propuestas</a></li>
        <li><a href="integrantes.php">👥 Integrantes</a></li>
    </ul>

</div>

<!-- =======================
     CONTENIDO
======================== -->

<div class="principal">

<div class="contenedor-lugares">

<h1 class="titulo-lugares">
    Lugares Turísticos de Huacho
</h1>


<!-- ===================================== -->
<!-- PLAZA DE ARMAS -->
<!-- ===================================== -->

<div class="tarjeta-lugar">

    <div class="info-lugar">

        <h2>Plaza de Armas de Huacho</h2>

        <p>
            La Plaza de Armas de Huacho es el principal espacio público de la ciudad. Inaugurada en 1905, destaca por su pérgola en forma de reloj, jardines y edificios históricos, siendo un lugar de encuentro para actividades culturales, cívicas y religiosas.
        </p>

    </div>

    <div class="slider">

        <img src="plaza1.jpg" class="activa">
        <img src="plaza2.jpg">
        <img src="plaza3.jpg">

        <div class="puntos">
            <span class="punto activo"></span>
            <span class="punto"></span>
            <span class="punto"></span>

        </div>

    </div>

</div>


<!-- ===================================== -->
<!-- MUSEO -->
<!-- ===================================== -->

<div class="tarjeta-lugar">

    <div class="info-lugar">

        <h2>Museo Arqueológico Regional</h2>

        <p>
       El Museo Arqueológico Regional de Huacho conserva piezas de las culturas Huaura y Chancay. Su principal atractivo es el “Hombre Tatuado de Huacho”, permitiendo conocer la historia y costumbres de las antiguas civilizaciones de la costa central del Perú.

    </div>

    <div class="slider">

        <img src="museo1.jpg" class="activa">
        <img src="museo2.jpg">
        <img src="museo3.jpg">
        <img src="museo4.jpg">
        <img src="museo5.jpg">

        <div class="puntos">
            <span class="punto activo"></span>
            <span class="punto"></span>
            <span class="punto"></span>
            <span class="punto"></span>
            <span class="punto"></span>
        </div>

    </div>

</div>

<!-- ===================================== -->
<!-- Puerto -->
<!-- ===================================== -->

<div class="tarjeta-lugar">

    <div class="info-lugar">

        <h2>Puerto de Huacho</h2>

        <p>
            El Puerto de Huacho es uno de los principales centros marítimos de la ciudad. Destaca por su actividad pesquera y comercial, siendo importante para el desarrollo económico de la región. Cuenta con un muelle e infraestructura destinada al transporte y almacenamiento de productos, especialmente relacionados con la industria pesquera.
        </p>

    </div>

    <div class="slider">

        <img src="puerto1.jpg" class="activa">
        <img src="puerto2.jpg">
        <img src="puerto3.jpg">
        <img src="puerto4.jpg">

        <div class="puntos">
            <span class="punto activo"></span>
            <span class="punto"></span>
            <span class="punto"></span>
            <span class="punto"></span>
        </div>

    </div>

</div>

<!-- ===================================== -->
<!-- PITTALUGA -->
<!-- ===================================== -->

<div class="tarjeta-lugar">

    <div class="info-lugar">

        <h2> La casa Pittaluga</h2>

        <p>
        La Casona Pittaluga es un monumento histórico de Huacho construido en estilo republicano con influencia neoclásica y afrancesada. Destaca por su valor arquitectónico y cultural, siendo uno de los principales patrimonios históricos de la ciudad.
        </p>

    </div>

    <div class="slider">

        <img src="pitulaga1.jpg" class="activa">

        <div class="puntos">
            <span class="punto activo"></span>
        </div>

    </div>

</div>

<!-- ===================================== -->
<!-- EL PARAÍSO -->
<!-- ===================================== -->

<div class="tarjeta-lugar">

    <div class="info-lugar">

        <h2>Albufera El Paraíso</h2>

        <p>
        La Albufera El Paraíso es un hermoso humedal costero reconocido por su gran biodiversidad y por ser refugio de numerosas especies de aves residentes y migratorias. Sus paisajes naturales, la tranquilidad del lugar y la riqueza ecológica la convierten en uno de los principales destinos para el turismo de naturaleza y la educación ambiental en la provincia de Huaura.
        </p>

    </div>

    <div class="slider">

        <img src="paraiso1.jpg" class="activa">
        <img src="paraiso2.jpg">


        <div class="puntos">
            <span class="punto activo"></span>
            <span class="punto"></span>

        </div>

    </div>

</div>

</div>
</div>

<!-- ===================================== -->
<!-- JAVASCRIPT DEL CARRUSEL -->
<!-- ===================================== -->

<script>

document.querySelectorAll(".slider").forEach(slider => {

    const imagenes = slider.querySelectorAll("img");
    const puntos = slider.querySelectorAll(".punto");

    let actual = 0;

    function mostrar(indice){

        imagenes.forEach(img => img.classList.remove("activa"));
        puntos.forEach(p => p.classList.remove("activo"));

        imagenes[indice].classList.add("activa");
        puntos[indice].classList.add("activo");
    }

    mostrar(0);

    setInterval(() => {

        actual++;

        if(actual >= imagenes.length){
            actual = 0;
        }

        mostrar(actual);

    },3000);

});

</script>

</body>
</html>