<?php
/**
 * Proyecto DWES - Indice de la asignatura.
 *
 * Indice de la asignatura Desarrollo Web en Entorno Servidor con un apartado por unidad
 * y enlaces a la documentacion y a los proyectos de cada tema.
 *
 * @author Juan Rivera Ordóñez
 * @since 01/10/2026
 * @version Última revisión: 03/12/2026
 */
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DWES. Juan Rivera Ordoñez</title>
    <link rel="stylesheet" href="./webroot/css/indice.css">
    <script src="./webroot/script/script.js"></script>
</head>

<body>
    <header id="inicio">
        <img src="./webroot/images/logo.png" alt="Logo de I.E.S. Los Sauces" class="logo">
        <h1>PROYECTO DWES JUAN RIVERA ORDÓÑEZ</h1>
    </header>

    <main>

        <section id="UD1">
            <h2>1.DESARROLLO WEB EN ENTORNO SERVIDOR</h2>
            <div class="caja_practicas">
                <a href="./webroot/docs/EstudioTema1.pdf" class="cajas_imagenes" target="_blank">Estudio tema 1</a>
            </div>
            
        </section>


        <section id="UD2">
            <h2>2.INSTALACIÓN, CONFIGURACIÓN Y DOCUMENTACIÓN DEL ENTORNO DE DESARROLLO Y DEL ENTORNO DE EXPLOTACIÓN</h2>
                <a href="https://github.com/juanrivord/JRODAWProyectoDAW/blob/master/docs/Guia_Instalacion_JRO_USED.md" class="cajas_imagenes" target="_blank">USED - Servidor Web</a>
                <a href="https://github.com/juanrivord/JRODAWProyectoDAW/blob/master/docs/Guia_proyectos_JRO_VSC.md" class="cajas_imagenes" target="_blank">W11ED - Cliente</a>
                <a href="./webroot/docs/estudioClasesFuncionesPHP.pdf" class="cajas_imagenes" target="_blank">Estudio clases y funciones PHP</a>
        </section>


        <section id="UD3">
            <a href="../JRODWESProyectoTema3/indexProyectoTema3.php"><h2>3.CARACTERÍSTICAS DEL LENGUAJE PHP</h2></a>
            
        </section>


        <section id="UD4">
            <a href="../JRODWESProyectoTema4/indexProyectoTema4.php"><h2>4.TÉCNICAS DE ACCESO A DATOS EN PHP</h2></a>

        </section>

        <section id="UD5">
            <h2>5.DESARROLLO DE APLICACIONES WEB</h2>
            <a href="../JRODWESProyectoTema5/indexProyectoTema5.php" class="cajas_imagenes">Proyecto tema 5</a>
            <a href="../JRODWESProyectoLoginLogoffTema5/indexProyectoLoginLogoffTema5.php" class="cajas_imagenes">Proyecto LoginLogoff tema 5</a>
            
        </section>


        <section id="UD6">
            <h2>6.APLICACIONES WEB MULTICAPA</h2>
            <a href="../JRODWESLoginLogoff/indexLoginLogoff.php" class="cajas_imagenes">Login Logoff</a>
            
        </section>


        <section id="UD7">
            <h2>7.PROGRAMACIÓN DE SERVICIOS WEB</h2>
            
        </section>
        
        
        <section id="UD8">
            <h2>8.DESARROLLO DE APLICACIONES WEB HÍBRIDAS</h2>
            
        </section>

        
    </main>
    <footer>
        <address>
            <p>&copy; 2025-2026 <span><a href="../index.html">Juan Rivera Ordoñez</a></span>- I.E.S. Los Sauces</p>
            <p><a href="https://github.com/juanrivord/JRODWESProyectoDWES"><img src="./webroot/images/github.png" alt="Imagen de github"></a></p>
        </address>
    </footer>
</body>
</html>