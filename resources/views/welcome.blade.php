<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:wght@300&family=Teko:wght@300..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="shortcut icon" href="{{ asset('imagenes/favicon.png') }}" type="image/x-icon">



    <title>Document</title>
</head>
<body>
    <header>
            <div class="logo"><img src="{{ asset('imagenes/Logo.png') }}" alt="logo"></div>
            <nav>
                <ul class="navegacion">
                    <li><a href="">Inicio</a></li>
                    <li><a href="">Deportes</a></li>
                    <li><a href="">Contacto</a></li>
                    <li><a href="">Cracteristicas</a></li>
                </ul>       
            </nav>

            @if (Route::has('login'))
                <div class="botones">
                    <a href="{{ route('login') }}" id="login">Log in</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" id="register">Register</a>
                    @endif
                </div>
            @endif
    </header>
    <main>
        <section id="sec_1">
            <div class="caja"><ion-icon name="flash-outline" class="rayo"></ion-icon>Plataforma #1 en reservas deportivas</div>
            <div class="titulo">
                <h1>SPORTBOOKING <br> PLATFORM</h1>
                <div class="subtitulo">
                    <p>Accede a las mejores instalaciones deportivas de tu ciudad. Fútbol, Tenis, Rugby y Baloncesto a un click de distancia.</p>
                </div>
                <div class="explorar">
                    <a href="{{ route('bookings.create') }}" class="btn_explorar" style="display: inline-block; text-decoration: none; text-align: center;">Explorar pistas</a>
                </div>
            </div>
            <div class="stats">
                <div class="stat">
                    <h2 class="counter" data-count="500">0</h2>
                    <p>Pistas disponibles</p>
                </div>
                <div class="stat">
                    <h2 class="counter" data-count="50000">0</h2>
                    <p>Reservas Mensuales</p>
                </div>
                <div class="stat">
                    <h2 class="counter" data-count="4.9">0</h2>
                    <p>Valoración Media</p>
                </div>
            </div>
        </section>
        <section id="sec_2">
            <h2>Deportes</h2>
            <p>Pasa el ratón sobre cada deporte para ver más información y reservar tu pista.</p>
            <div class="tarjetas-deporte">
                <div class="futbol"><img src="{{ asset('imagenes/futbol.png') }}" alt=""></div>
                <div class="rugby"><img src="{{ asset('imagenes/rugby.png') }}" alt=""></div>
                <div class="baloncesto"><img src="{{ asset('imagenes/baloncesto.png') }}" alt=""></div>
                <div class="tenis"><img src="{{ asset('imagenes/tenis.png') }}" alt=""></div>
            </div>
        </section>
        <section id="sec_3">
            <h2>Precios</h2>
            <div class="precios">

                <article class="tarjeta-precio">
                    <h3 class="plan-titulo">Basic    <ion-icon name="star-outline"></ion-icon></h3>
                    <p class="plan-subtitulo">Perfecto para jugadores casuales</p>
                    <div class="precio">$9<span>/mes</span></div>
                    <ul class="lista-caracteristicas">
                        <li><ion-icon name="checkmark"></ion-icon> 5 reservas al mes</li>
                        <li><ion-icon name="checkmark"></ion-icon> Acceso a pistas básicas</li>
                        <li><ion-icon name="checkmark"></ion-icon> Soporte por email</li>
                        <li><ion-icon name="checkmark"></ion-icon> App móvil</li>
                    </ul>
                    <button class="btn_comprar"><p>Comprar ahora</p></button>
                </article>

                <article class="tarjeta-precio-popular">
                    <h3 class="plan-titulo">Pro <ion-icon name="diamond-outline"></ion-icon></h3>
                    <p class="plan-subtitulo">Para deportistas regulares</p>
                    <div class="precio">$29<span>/mes</span></div>
                    <ul class="lista-caracteristicas">
                        <li><ion-icon name="checkmark"></ion-icon> Reservas ilimitadas</li>
                        <li><ion-icon name="checkmark"></ion-icon> Acceso a todas las pistas</li>
                        <li><ion-icon name="checkmark"></ion-icon> Soporte prioritario</li>
                        <li><ion-icon name="checkmark"></ion-icon> Estadísticas de juego</li>
                        <li><ion-icon name="checkmark"></ion-icon> Descuentos en eventos</li>
                    </ul>
                    <button class="btn_comprar">Comprar ahora</button>
                </article>

                <article class="tarjeta-precio">
                    <h3 class="plan-titulo">Premium <ion-icon name="ribbon-outline"></ion-icon></h3>
                    <p class="plan-subtitulo">La experiencia completa</p>
                    <div class="precio">$49<span>/mes</span></div>
                    <ul class="lista-caracteristicas">
                        <li><ion-icon name="checkmark"></ion-icon> Todo en Pro</li>
                        <li><ion-icon name="checkmark"></ion-icon> Pistas VIP exclusivas</li>
                        <li><ion-icon name="checkmark"></ion-icon> Equipamiento incluido</li>
                        <li><ion-icon name="checkmark"></ion-icon> Eventos privados</li>
                    </ul>
                    <button class="btn_comprar">Comprar ahora</button>
                </article>
            </div>
            <div class="informacion-proteccion">
                <p>Todos los planes incluyen prueba gratuita de 7 días</p>
                <p><i class="fa-solid fa-lock"></i> Pago seguro        <i class="fa-solid fa-credit-card"></i> Cancela cuando quieras        <i class="fa-solid fa-mobile-screen-button"></i> Acceso multiplataforma</p>
            </div>
        </section>
        <section id="sec_4">
            <h2>Características</h2>

            <div class="tarjetas">
                <div class="card">
                    <span class="iconos"><img src="{{ asset('svg/reloj.svg') }}" alt=""></span>
                    <h3>Disponibilidad 24/7</h3>
                    <p>Reserva en cualquier momento, la plataforma está disponible las 24 horas.</p>
                </div>
                <div class="card">
                    <span class="iconos"><img src="{{ asset('svg/escudo.svg') }}" alt=""></span>
                    <h3>Pago Seguro</h3>
                    <p>Transacciones protegidas con encriptación de nivel bancario.</p>
                </div>
                <div class="card">
                    <span class="iconos"><img src="{{ asset('svg/ubicacion.svg') }}" alt=""></span>
                    <h3>Múltiples Ubicaciones</h3>
                    <p>Encuentra pistas cerca de ti en toda la ciudad.</p>
                </div>
                <div class="card">
                    <span class="iconos"><img src="{{ asset('svg/movil.svg') }}" alt=""></span>
                    <h3>App Móvil</h3>
                    <p>Gestiona tus reservas desde cualquier dispositivo.</p>
                </div>
                <div class="card">
                    <span class="iconos"><img src="{{ asset('svg/personas.svg') }}" alt=""></span>
                    <h3>Reservas Grupales</h3>
                    <p>Organiza partidos y comparte gastos con tus amigos.</p>
                </div>
                <div class="card">
                    <span class="iconos"><img src="{{ asset('svg/estrella.svg') }}" alt=""></span>
                    <h3>Sistema de Reseñas</h3>
                    <p>Consulta opiniones de otros usuarios antes de reservar.</p>
                </div>
            </div>
        </section>
        <section id="sec_5">
            <h2>OPINIONES VERIFICADAS DE <span>CLIENTES</span></h2>
            <p>Nuestra plataforma está diseñada para ofrecerte la mejor experiencia en reservas deportivas. Tecnología de vanguardia al servicio del deporte.</p>
            <div class="reseñas">
                <div class="reseña">
                    <img src="{{ asset('imagenes/Perfil_M.png') }}" alt="">
                    <div class="contenido">
                        <img src="{{ asset('svg/5_estrellas.svg') }}" alt="">
                        <h3>Manuel Rives Candela</h3>
                        <p>Servicio impecable, superó mis expectativas desde el primer momento.</p>                        
                    </div>
                </div>
                <div class="reseña">
                    <img src="{{ asset('imagenes/Perfil_D.png') }}" alt="">
                    <div class="contenido">
                        <img src="{{ asset('svg/5_estrellas.svg') }}" alt="">
                        <h3>David Fernandez Ponz</h3>
                        <p>Experiencia perfecta, repetiré sin dudarlo y traeré a mas amigos.</p>                        
                    </div>
                </div>
                <div class="reseña">
                    <img src="{{ asset('imagenes/Perfil_W.png') }}" alt="">
                    <div class="contenido">
                        <img src="{{ asset('svg/5_estrellas.svg') }}" alt="">
                        <h3>Wendy Martín Covez</h3>
                        <p>Atención rápida y profesional, un 10 en todos los sentidos.</p>                        
                    </div>
                </div>
            </div>
        </section>
        <section id="sec_6">
            <h2>Encuéntranos</h2>
            <div class="informacion">
                <div class="tarjetas_sec6">
                    <div class="tarjeta_info">
                        <span class="iconos"><img src="{{ asset('svg/reloj.svg') }}" alt=""></span>
                        <h3>Horario</h3>
                        <div>
                            <p>Lunes - Viernes: 7:00 - 23:00</p>
                            <p>Sábados: 8:00 - 22:00</p>
                            <p>Domingos: 9:00 - 21:00</p>                        
                        </div>
                    </div>
                    <div class="tarjeta_info">
                        <span class="iconos"><img src="{{ asset('svg/ubicacion.svg') }}" alt=""></span>
                        <h3>Direccion</h3>
                        <div>
                            <p>Polideportivo Municipal</p>
                            <p>Calle del Deporte, 123</p>
                            <p>28001 Madrid, España</p>
                        </div>
                    </div>
                    <div class="tarjeta_info">
                        <span class="iconos"><img src="{{ asset('svg/tlf_fijo.svg') }}" alt=""></span>
                        <h3>Contacto</h3>
                        <div>
                            <p>Tel: +34 900 123 456</p>
                            <p>Email: info@sportbooking.com</p>                        
                        </div>
                    </div>
                </div>
                <aside class="mapa">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15416.108983250895!2d-0.7022893292571272!3d38.275741444991496!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd63b5d4cfa231f7%3A0xa7f536d05d55f7d1!2sCiudad%20Deportiva%20Juan%20%C3%81ngel%20Romero!5e1!3m2!1ses!2ses!4v1765728371753!5m2!1ses!2ses" width="1200" height="699" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </aside>
            </div>
        </section>
    </main>
    <footer>
        <div class="footer">
            <div class="logo_redes">
                <img src="{{ asset('imagenes/Logo.png') }}" alt="logo">
                <p>La plataforma líder en reservas de pistas deportivas. Conectamos deportistas con las mejores instalaciones.</p>
                <img src="{{ asset('svg/redes.svg') }}" alt="">
            </div>
            <div class="enlaces_rapidos">
                <p><span>Enlaces Rápidos</span></p>
                <ul>
                    <li><a href="">Inicio</a></li>
                    <li><a href="">Deportes</a></li>
                    <li><a href="">Contacto</a></li>
                    <li><a href="">Cracteristicas</a></li>
                    <li><a href="">FAQs</a></li>
                </ul>
            </div>
            <div class="deportes">
                <p><span>Deportes</span></p>
                <ul>
                    <li><a href="">Futbol</a></li>
                    <li><a href="">Tenis</a></li>
                    <li><a href="">Rugby</a></li>
                    <li><a href="">Baloncesto</a></li>
                    <li><a href="">Pádel</a></li>
                </ul>
            </div>
            <div class="contacto">
                <p><span>Contacto</span></p>
                <ul>
                    <li><img src="{{ asset('svg/correo_verde_clarito.svg') }}" alt=""><a href="">info@sportbooking.com</a></li>
                    <li><img src="{{ asset('svg/tlf_fijo_verde_clarito.svg') }}" alt=""><a href=""> +34 900 123 456</a></li>
                    <li><img src="{{ asset('svg/ubicacion_verde_clarito.svg') }}" alt=""><a href="">Madrid, España</a></li>
                </ul>
            </div>
            
        </div>
        <div class="derechos">
            <div class="texto_derechos">
                <p>© 2010-2025 SportBooking S.L. Todos los derechos reservados.</p>
                <p>Política de Privacidad    Términos de Uso</p>
            </div>
        </div>
    </footer>
    <script src="{{ asset('js/counter-animation.js') }}"></script>
</body>
</html>