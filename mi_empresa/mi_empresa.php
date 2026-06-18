<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi empresa</title>
    <link rel="shortcut icon" href="./images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="./css/normalize.css">
    <link rel="stylesheet" href="./css/estilos.css">
</head>

<body>

    <header class="hero">
        <nav class="nav container">
            <div class="nav__logo">
                <h2 class="nav__title">Nuestra empresa</h2>
            </div>

            <ul class="nav__link nav__link--menu">
                <li class="nav__items">
                    <a href="#" class="nav__links">Inicio</a>
                </li>
                <li class="nav__items">
                    <a href="#" class="nav__links">Acerca de</a>
                </li>
                <li class="nav__items">
                    <a href="#" class="nav__links">Contacto</a>
                </li>
                <li class="nav__items">
                    <a href="./../index.php" class="nav__links">Volver a la página principal</a>
                </li>

                <img src="./images/close.svg" class="nav__close">
            </ul>

            <div class="nav__menu">
                <img src="./images/menu.svg" class="nav__img">
            </div>
        </nav>

        <section class="hero__container container">
            <h1 class="hero__title">Mancera Francisco Salvador</h1>
            <p class="hero__paragraph">Bienvenido a nuestra empresa</p>
            <a href="#" class="cta">Contáctanos</a>
        </section>
    </header>

    <main>
        <section class="container about">
            <h2 class="subtitle">¿Qué realizamos?</h2>
            <p class="about__paragraph">Nuestro equipo se dedica al desarrollo de aplicaciones web de uso industrial y personal.</p>

            <div class="about__main">
                <article class="about__icons">
                    <h3 class="about__title">Necesidades</h3>
                    <p class="about__paragrah">Armamos un plan de acción de acuerdo a tus necesidades.</p>
                </article>

                <article class="about__icons">
                    <h3 class="about__title">Procesos</h3>
                    <p class="about__paragrah">Estudiamos los procesos que intervienen en tu producción.</p>
                </article>

                <article class="about__icons">
                    <h3 class="about__title">Efectividad</h3>
                    <p class="about__paragrah">Adaptamos los procesos de manera digital, para que puedas operar.</p>
                </article>
            </div>
        </section>

        <section class="knowledge">
            <div class="knowledge__container container">
                <div class="knowledege__texts">
                    <h2 class="subtitle">¿Cuál es nuestra misión?</h2>
                    <p class="knowledge__paragraph">Simplificar la gestión de procesos industriales a través de aplicaciones web intuitivas y escalables, optimizando la eficiencia y reduciendo costos, además de crear experiencias digitales excepcionales que superen las expectativas de nuestros clientes, facilitando la interacción y mejorando la productividad.</p>
                </div>

                <figure class="knowledge__picture">
                    <img src="./images/shutterstock_1844044162.jpg" class="knowledge__img">
                </figure>
            </div>
        </section>

        <section class="testimony">
            <div class="testimony__container container">
                <img src="./images/leftarrow.svg" class="testimony__arrow" id="before">

                <section class="testimony__body testimony__body--show" data-id="1">
                    <div class="testimony__texts">
                        <h2 class="subtitle">Visión</h2>
                        <p class="testimony__review">Convertirnos en la referencia en el desarrollo de interfaces intuitivas y amigables, que conecten a las personas con la tecnología de forma natural.</p>
                    </div>

                    <figure class="testimony__picture">
                        <img src="./images/im1.jpg" class="testimony__img">
                    </figure>
                </section>

                <section class="testimony__body" data-id="2">
                    <div class="testimony__texts">
                        <h2 class="subtitle">Visión</h2>
                        <p class="testimony__review">Optimizar los procesos de producción en la industria manufacturera mediante el desarrollo de aplicaciones web a medida, aumentando la eficiencia y la calidad.</p>
                    </div>

                    <figure class="testimony__picture">
                        <img src="./images/im2.jpg" class="testimony__img">
                    </figure>
                </section>

                <section class="testimony__body" data-id="3">
                    <div class="testimony__texts">
                        <h2 class="subtitle">Visión</h2>
                        <p class="testimony__review">Convertirnos en el socio tecnológico de confianza para las empresas del sector manufacturero, ayudándolas a alcanzar la excelencia operativa.</p>
                    </div>

                    <figure class="testimony__picture">
                        <img src="./images/im3.jpg" class="testimony__img">
                    </figure>
                </section>

                <section class="testimony__body" data-id="4">
                    <div class="testimony__texts">
                        <h2 class="subtitle">Visión</h2>
                        <p class="testimony__review">Crear aplicaciones web únicas y personalizadas que se adapten a las necesidades individuales de cada cliente, ofreciendo una experiencia digital superior.</p>
                    </div>

                    <figure class="testimony__picture">
                        <img src="./images/im4.jpg" class="testimony__img">
                    </figure>
                </section>


                <img src="./images/rightarrow.svg" class="testimony__arrow" id="next">
            </div>
        </section>

        <section class="questions container">
            <h2 class="subtitle">Preguntas frecuentes</h2>
            <section class="questions__container">
                <article class="questions__padding">
                    <div class="questions__answer">
                        <h3 class="questions__title">Nuestros datos
                            <span class="questions__arrow">
                                <img src="./images/arrow.svg" class="questions__img">
                            </span>
                        </h3>

                        <p class="questions__show"><b>Razón Social: </b>Mancera Francisco Salvador 
                        <br>
                        <b>Rubro: </b>Desarrollo de Software.
                        <br>
                        <b>Sucursal: </b>Bulnes 488.
                        <br>
                        <b>Tipo de empresa: </b>Unipersonal.
                        </p>
                        
                    </div>
                </article>

                <!-- <article class="questions__padding">
                    <div class="questions__answer">
                        <h3 class="questions__title">¿Qué aprenderé en este curso?
                            <span class="questions__arrow">
                                <img src="./images/arrow.svg" class="questions__img">
                            </span>
                        </h3>

                        <p class="questions__show">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quos
                            facere, quidem eum id excepturi assumenda explicabo nam accusamus veritatis voluptates
                            eveniet adipisci, dicta nihil nemo modi possimus officiis quam atque? Lorem ipsum, dolor sit
                            amet consectetur adipisicing elit. Quos facere, quidem eum id excepturi assumenda explicabo
                            nam accusamus veritatis voluptates eveniet adipisci, dicta nihil nemo modi possimus officiis
                            quam atque?</p>
                    </div>
                </article>

                <article class="questions__padding">
                    <div class="questions__answer">
                        <h3 class="questions__title">¿Qué es CSS GRID?
                            <span class="questions__arrow">
                                <img src="./images/arrow.svg" class="questions__img">
                            </span>
                        </h3>

                        <p class="questions__show">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quos
                            facere, quidem eum id excepturi assumenda explicabo nam accusamus veritatis voluptates
                            eveniet adipisci, dicta nihil nemo modi possimus officiis quam atque? Lorem ipsum, dolor sit
                            amet consectetur adipisicing elit. Quos facere, quidem eum id excepturi assumenda explicabo
                            nam accusamus veritatis voluptates eveniet adipisci, dicta nihil nemo modi possimus officiis
                            quam atque?</p>
                    </div>
                </article> -->
            </section>
    </main>

    <footer class="footer">
        <section class="footer__container container">
            <nav class="nav nav--footer">
                <h2 class="footer__title">Nuestra empresa</h2>

                <ul class="nav__link nav__link--footer">
                    <li class="nav__items">
                        <a href="#" class="nav__links">Inicio</a>
                    </li>
                    <li class="nav__items">
                        <a href="#" class="nav__links">Acerca de</a>
                    </li>
                    <li class="nav__items">
                        <a href="#" class="nav__links">Contacto</a>
                    </li>
                </ul>
            </nav>

            <form class="footer__form" action="https://formspree.io/f/mknkkrkj" method="POST">
                <h2 class="footer__newsletter">Contáctanos</h2>
                <div class="footer__inputs">
                    <input type="email" placeholder="Email:" class="footer__input" name="_replyto">
                    <input type="submit" value="Registrate" class="footer__submit">
                </div>
            </form>
        </section>

        <section class="footer__copy container">
            <div class="footer__social">
                <a href="https://www.facebook.com/franciscosmancera/" class="footer__icons"><img src="./images/facebook.svg" class="footer__img"></a>
                <a href="https://x.com/frans_mancera" class="footer__icons"><img src="./images/twitter.svg" class="footer__img"></a>
                <a href="#" class="footer__icons"><img src="./images/youtube.svg" class="footer__img"></a>
            </div>

            <h3 class="footer__copyright">Derechos reservados &copy; Mancera Francisco Salvador</h3>
        </section>
    </footer>

    <script src="./js/slider.js"></script>
    <script src="./js/questions.js"></script>
    <script src="./js/menu.js"></script>
</body>

</html>