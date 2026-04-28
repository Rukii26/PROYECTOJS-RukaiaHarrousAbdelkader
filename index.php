<?php

if (isset($_FILES['logo']) && isset($_POST['nombre']) && isset($_POST['descripcion'])) {

        $nombreImg = basename($_FILES["logo"]["name"]);
        $temporalImg = $_FILES["logo"]["tmp_name"];
        $ruta = "./img/".htmlspecialchars($nombreImg);
        move_uploaded_file($temporalImg,$ruta);

        $nombre=$_POST['nombre'];
        $descripcion=$_POST['descripcion'];

        $hero=isset($_POST['hero']) ? $_POST['hero'] : '';    
        $iniciativaSocial=isset($_POST['iniciativaSocial']) ? $_POST['iniciativaSocial'] : '';
        $quienesSomos=isset($_POST['quienesSomos']) ? $_POST['quienesSomos'] : '';
        $galeria=isset($_POST['galeria']) ? $_POST['galeria'] : '';
        $contacto=isset($_POST['contacto']) ? $_POST['contacto'] : '';
        
        $colorPrincipal=isset($_POST['colorPrincipal']) ? $_POST['colorPrincipal'] : '';
        $fuente=isset($_POST['fuentes']) ? $_POST['fuentes'] : '';
        $modo=isset($_POST['modo']) ? $_POST['modo'] : '';

        if ($fuente=="segoe") {
            $font="'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
        } elseif ($fuente=="arial") {
            $font="Arial, Helvetica, sans-serif";
        } else {
            $font="Verdana, Geneva, Tahoma, sans-serif";
        }

        if ($modo=="claro") {
            $fondoColor="white";
        }else if ($modo="oscuro") {
            $fondoColor="black";
        }

    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CatCare</title>
        <link rel="stylesheet" href="./css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
        <link rel="shortcut icon" href="<?php echo $ruta ?>" type="image/x-icon">   
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Grandstander:ital,wght@0,100..900;1,100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="./css/externo.css">

        <style>
            body{
                font-family: <?php echo $font ?>;
                background-color: <?php echo $fondoColor ?>;
            }

            h1, h2, h3, h4, p{
                color: <?php echo $colorPrincipal ?>;
            }
            button{
                background-color: <?php echo $colorPrincipal ?>;
            }
            
        </style>
    </head>
    <body>
        <header>
            <a class="logo" href="./index.html"><img src="<?php echo $ruta ?>" alt="Logo"></a>
            <nav>
                <ul>
                    <li><a href="./index.html">Inicio</a></li>                
                    <li><a href="#servicios">Servicios</a></li>       
                    <li><a href="#actoSocial">Acto Social</a></li>       
                    <li><a href="#galeria">Galeria</a></li>       
                    <li><a class="tienda" href="./html/noticias.html">Tienda</a></li>       
                    <li><a href="#contacto">Contacto</a></li>       
                </ul>
            </nav>
        </header>
        <main>
            <h1><?php echo $nombre ?></h1>
            <div class="tooltip-container">
                <div class="button-content">
                    <span class="text">Share</span>
                    <svg
                    class="share-icon"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    width="24"
                    height="24"
                    >
                    <path
                        d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92c0-1.61-1.31-2.92-2.92-2.92zM18 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM6 13c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm12 7.02c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z"
                    ></path>
                    </svg>
                </div>
                <div class="tooltip-content">
                    <div class="social-icons">
                    <a href="#" class="social-icon twitter">
                        <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        width="24"
                        height="24"
                        >
                        <path
                            d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"
                        ></path>
                        </svg>
                    </a>
                    <a href="#" class="social-icon facebook">
                        <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        width="24"
                        height="24"
                        >
                        <path
                            d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"
                        ></path>
                        </svg>
                    </a>
                    <a href="#" class="social-icon linkedin">
                        <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        width="24"
                        height="24"
                        >
                        <path
                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                        ></path>
                        </svg>
                    </a>
                    </div>
                </div>
            </div>
            <?php
                if ($hero) {
                    ?>
                    <section class="hero">
                        <div class="texto">
                            <h2>Peluquería y cuidado felino</h2>
                            <p><?php echo $descripcion; ?></p>
                            <button class="botonReserva">Reserva tu cita</button>
                        </div>
                        <div class="imagen">
                            <img src="./img/3.jpg" alt="">
                        </div>
                    </section>
                <?php }
            ?>
            <?php 
                if ($quienesSomos) {
                    ?>
                    <section class="servicios" id="servicios">
                        <h2>¿Qué servicios ofrecemos?</h2>
                        <p>A continuación, descubre los servicios que hemos diseñado para el cuidado y bienestar de tu gato. </p>
                        <div class="tarjetas">
                            <div class="tarjeta">
                                <div class="imagen">
                                    <img src="./img/1.jpg" alt="">
                                </div>
                                <div class="texto">
                                    <p>Lavado suave que deja a tu gato limpio y fresco.</p>
                                </div>
                            </div>
                            <div class="tarjeta">
                                <div class="imagen">
                                    <img src="./img/2.jpg" alt="">
                                </div>
                                <div class="texto">
                                    <p>Corte y cepillado para un pelaje sano y sin nudos.</p>
                                </div>
                            </div>
                            <div class="tarjeta">
                                <div class="imagen">
                                    <img src="./img/4.jpg" alt="">
                                </div>
                                <div class="texto">
                                    <p>Elimina pulgas y protege su bienestar.</p>
                                </div>
                            </div>   
                                                    
                        </div>
                        <button>Mas información</button>     
                    </section>                    
                <?php }
                if ($iniciativaSocial) {
                ?>
                    <section class="actoSocial" id="actoSocial">
                        <div class="imagen">
                            <img src="./img/9.jpg" alt="">
                        </div>
                        <div class="texto">
                            <h2>Iniciativa Social</h2>
                            <p>En <span class="nombreDestacado">CatCare</span> creemos en el cuidado felino para todos. Por eso, hemos creado una iniciativa social dedicada a ayudar a los gatos callejeros, ofreciéndoles servicios de despulgamiento y lavado de forma totalmente gratuita. Estas jornadas se realizan los <b>lunes, miércoles y viernes</b>, con el objetivo de mejorar su salud, bienestar y calidad de vida, aportando nuestro granito de arena a la comunidad.</p>
                            <div class="cuadros">
                                <div class="cuadro">
                                    <h3>200+</h3>
                                    <p>Gatos callejeros atendidos</p>
                                </div>
                                <div class="cuadro">
                                    <h3>100%</h3>
                                    <p>Servicio totalmente gratuito</p>
                                </div>
                            </div>
                        </div>
                    </section>                    
                <?php }
            ?>
            

            <?php 
                if ($galeria) {
                    ?>
                    <section class="galeriaImagenes" id="galeria">
                        <h2>Gatitos felices dueños contentos</h2>
                        <p>A continuación, verás a nuestros gatos felices tras su paso por <span class="nombreDestacado">CatCare</span>.</p>
                        <div class="carrusel">
                            <img src="./img/6.jpg" alt="">
                        </div>
                    </section>
            <?php   }
            if ($contacto) {
                ?>
                <section class="contacto" id="contacto">
                    <div class="parteIzquierda">
                        <div class="cuadros">
                            <div class="cuadro">
                                <div class="icono"><i class="fa-solid fa-location-dot"></i></div>
                                <div class="texto">
                                    <h3>Dirección</h3>
                                    <p>Calle Bigotes Felices, 12, 51001 Ceuta, España</p>
                                </div>
                            </div>
                            <div class="cuadro">
                                <div class="icono"><i class="fa-solid fa-clock"></i></div>
                                <div class="texto">
                                    <h3>Horario</h3>
                                    <p>Lunes a Viernes: 10:00 – 14:00 / 16:00 – 20:00 | Sábados: 10:00 – 14:00 | Domingos: Cerrado</p>
                                </div>
                            </div>
                            <div class="cuadro">
                                <div class="icono"><i class="fa-solid fa-phone"></i></div>
                                <div class="texto">
                                    <h3>Teléfono</h3>
                                    <p>+34 956 123 789</p>
                                </div>
                            </div>
                            <div class="cuadro">
                                <div class="icono"><i class="fa-solid fa-envelope"></i></div>
                                <div class="texto">
                                    <h3>Email</h3>
                                    <p>contacto@catcare.es</p>
                                </div>
                            </div>                    
                        </div>                                       
                    </div>
                    <div class="parteDerecha">
                        <form action="#" method="post">
                            <label for="nombre">Nombre completo</label>
                            <input type="text" name="nombre" placeholder="Introduce tu nombre completo"> 
                            <label for="email">Email</label>
                            <input type="email" name="email" placeholder="Introduce tu email">
                            <label for="mensaje">Cuentanos tus dudas</label>
                            <textarea name="mensaje" placeholder="Si tienes algo que decirnos o consultar hazlo por aqui."></textarea>
                            <button type="submit">Enviar</button>
                        </form>
                    </div>
                </section>
            <?php }
            ?>

        </main>
        <footer>
            <div class="iconos">
                <span><i class="fa-brands fa-youtube"></i></span>
                <span><i class="fa-brands fa-tiktok"></i></span>
                <span><i class="fa-brands fa-instagram"></i></span>
                <span><i class="fa-brands fa-facebook-f"></i></span>
            </div>
            <div class="enlaces">
                <ul>
                    <li><a href="./index.html">Inicio</a></li>                
                    <li><a href="./html/noticias.html">Servicios</a></li>       
                    <li><a href="./html/noticias.html">Acto Social</a></li>       
                    <li><a href="./html/noticias.html">Galeria</a></li>       
                    <li><a href="./html/noticias.html">Tienda</a></li>       
                    <li><a href="./html/noticias.html">Contacto</a></li>       
                </ul>
            </div>
            <div class="informacion">
                <h4>Mimos, estilo y bienestar para que tu gato brille como nunca.</h4>
            </div>
        </footer>
<?php }else {
    ?>
    <form action="#" method="post" enctype="multipart/form-data">
        <label for="logo">Logo de la empresa</label>
        <input type="file" name="logo" required><br>
        <label for="nombre">Nombre de la empresa</label><br>
        <input type="text" name="nombre" required><br>
        <label for="descripcion">Descripcion</label><br>
        <textarea name="descripcion" required></textarea><br>
        <label for="secciones">Qué secciones quieres que sean visibles?</label><br>
        <input type="checkbox" name="quienesSomos" value="quienesSomos">Quienes somos  <br>
        <input type="checkbox" name="galeria" value="galeria">Galeria <br>
        <input type="checkbox" name="contacto" value="contacto">Contacto <br>
        <input type="checkbox" name="hero" value="hero">Hero <br>
        <input type="checkbox" name="iniciativaSocial" value="iniciativaSocial">Acto Social <br>                
        <label for="colorPrincipal">Elige el color principal de la web</label><br>
        <input type="color" name="colorPrincipal"><br>
        <label for="fuente">Elige una de estas 3 fuentes</label>
        <select name="fuentes">
            <option value="segoe">Segoe UI</option>
            <option value="arial">Arial</option>
            <option value="verdana">Verdana</option>
        </select><br>
        <label for="modo">¿Modo claro/Modo oscuro?</label><br>
        <input type="radio" name="modo" value="claro">Claro 
        <input type="radio" name="modo" value="oscuro">Oscuro <br>
        <button type="submit">Enviar</button>
    </form>
<?php } ?>    
    </body>
    </html>