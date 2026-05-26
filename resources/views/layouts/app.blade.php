<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carmen Artesanía Floral</title>

    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Montserrat&display=swap" rel="stylesheet">


    <!-- ESTILOS  -->

    <style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Montserrat', sans-serif;
        background: linear-gradient(180deg, #fce4f2, #f7ebf5);
    }

    /* MENÚ */
    nav {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.2rem 4%;
        z-index: 10;
        background: transparent;
        box-sizing: border-box;
    }

    .nav-logo span {
        font-family: 'Dancing Script', cursive;
        font-size: 2.3rem;
        color: white;
        text-shadow: 0 2px 8px rgba(0,0,0,0.5); 
    }

    .nav-links {
        display: flex;
        gap: 1rem;
    }

    .nav-links a {
        color: white;
        text-decoration: none;
        font-size: 16px;
        font-family: 'Montserrat', sans-serif;
        padding: 12px 20px;
        background: rgba(227, 49, 243, 0.79);
        border-radius: 8px;
    }

    .nav-links a:hover {
        background: rgba(255,255,255,0.4);
    }

    /* HERO */
    .hero {
    position: relative;
    height: 80vh;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    padding-left: 5%;
    }

    .hero-texto {
    color: white;
    text-align: left;
    text-shadow: 0 2px 8px rgba(0,0,0,0.5);
    padding-top: 80px;
    }

    .hero-texto h1 {
    font-size: 5rem;
    font-family: 'Dancing Script', cursive;
    text-align: center;
    }

    .hero-btn {
    display: inline-block;
    margin-top: 1rem;
    padding: 12px 28px;
    background-color: #a83250;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    font-family: 'Montserrat', sans-serif;
    margin-bottom: 1.5rem;
    }

    .hero-texto p {
    font-size: 2.5rem;
    font-family: 'Dancing Script', cursive; 
    }

    /* HERO SERVICIOS */
    .hero2 {
    position: relative;
    height: 80vh;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    padding-left: 5%;
    }

    .hero2-texto {
    color: white;
    text-align: left;
    text-shadow: 0 2px 8px rgba(0,0,0,0.5);
    padding-top: 80px;
    }

    .hero2-texto h1 {
    font-size: 5rem;
    font-family: 'Dancing Script', cursive;
    text-align: center;
    }

    .hero2-btn {
    display: inline-block;
    margin-top: 1rem;
    padding: 12px 28px;
    background-color: #a83250;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    }

    .hero2-texto p {
    font-size: 2.5rem;
    font-family: 'Dancing Script', cursive; 
    }

    /* HERO CONTACTOS*/
    .hero3 {
    position: relative;
    height: 72vh;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    padding-left: 5%;
    }

    .hero3-texto {
    color: white;
    text-align: left;
    text-shadow: 0 2px 8px rgba(0,0,0,0.5);
    padding-top: 80px;
    }

    .hero3-texto h1 {
    font-size: 5rem;
    font-family: 'Dancing Script', cursive;
    text-align: center;
    }

    .hero3-btn {
    display: inline-block;
    margin-top: 1rem;
    padding: 12px 28px;
    background-color: #a83250;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    }

    .hero3-texto p {
    font-size: 2.5rem;
    font-family: 'Dancing Script', cursive; 
    }


    /* CATÁLOGO FLORES */
    .catalogo {
        padding: 4rem 8%;
        background: white;
        text-align: center;
    }

    .catalogo h2 {
        font-size: 2rem;
        font-weight: bold;
        color: #3b2a2a;
        margin-bottom: 3rem;
    }

    .catalogo h2 span {
        color: #a83250;
        font-style: italic;
    }

    .catalogo-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        max-width: 1100px;
        margin: 0 auto;
    }

    .flor-card {
        cursor: pointer;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #fff5f5;
    }

    .flor-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(168,50,80,0.2);
    }

    .flor-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .flor-card p {
        padding: 0.8rem;
        color: #3b2a2a;
        font-weight: bold;
        font-size: 0.95rem;
        margin: 0;
    }


    /* QUIENES SOMOS  */
    .about {
        display: flex;
        align-items: center;
        gap: 3rem;
        padding: 4rem 8%;
        background: white;
    }

    .about-texto {
        flex: 1;
        text-align: left;
        max-width: 400px;
    }

    .about-texto h2 {
        font-family: 'Dancing Script', cursive;
        font-size: 3.4rem;
        color:  #3b2a2a;
    }

    .about-texto p {
        color: #555;
        line-height: 1.8;
        font-size: 1rem;
    }

    .about-imagen {
        flex: 2;
        display: flex;
        justify-content: center;
    }

    .about-imagen img {
        width:500px;
        height: 400px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    /* RESUMEN SERVICIOS */

    .resumen {
        display: flex;
        align-items: center;
        gap: 3rem;
        padding: 4rem 8%;
        background: white;
    }

    .resumen-texto {
        flex: 1;
        text-align: left;
        max-width: 400px;
    }

    .resumen-texto h2 {
        font-family: 'Dancing Script', cursive;
        font-size: 3.4rem;
        color:  #3b2a2a;
    }

    .resumen-texto p {
        color: #555;
        line-height: 1.8;
        font-size: 1rem;
    }

    .resumen-imagen {
        flex: 2;
        display: flex;
        justify-content: center;
    }

    .resumen-imagen img {
        width:500px;
        height: 500px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    /* IMPORTANCIA SERVICIOS */
    .importancia {
        padding: 4rem 8%;
        background: white;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
    }

    .importancia-contenido {
        display: flex;
        gap: 4rem;
        align-items: flex-start;
        max-width: 1000px;
        margin: 0 auto;
    }

    .importancia-titulo {
        flex: 1;
    }

    .importancia-titulo h2 {
        font-size: 1.8rem;
        font-weight: bold;
        color: #3b2a2a;
        line-height: 1.3;
    }

    .importancia-lista {
        flex: 2;
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
    }

    .importancia-item {
        display: flex;
        gap: 1rem;
        align-items: flex-start;
    }

    .importancia-item span {
        color: #a83250;
        font-size: 1.2rem;
        font-weight: bold;
        margin-top: 2px;
    }

    .importancia-item p {
        color: #555;
        line-height: 1.7;
        margin: 0;
    }

    /* LOGO */
    .logo {
        margin: 2rem 0;
    }

    .logo img {
        max-width: 450px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        transition: transform 0.3s ease;
    }

    .logo img:hover {
        transform: scale(1.08);
    }

    /* CARRUSEL */
    .seccion-tienda {
        padding: 4rem 8%;
        background: #fdf0f0;
    }

    .seccion-tienda h2{
        font-family: 'Dancing Script', cursive;
        font-size: 2.8rem;
        color: #3b2a2a;
        margin-bottom: 2rem;
        margin-top: 1rem;
        text-align: center;    
    }

    .tienda-contenido {
        display: flex;
        align-items: center;
        gap: 3rem;
    }

    .tienda-texto {
        flex: 1;
        text-align: left;
        padding: 2rem;
        background: white;
        border-radius: 12px;
        border-left: 4px solid #a83250;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .tienda-texto h3 {
        font-family: 'Dancing Script', cursive;
        font-size: 2.4rem;
        color: #a83250;
        margin-bottom: 1rem;
    }

    .tienda-texto p {
        color: #555 ;
        line-height: 1.8;
        font-size: 1.4rem;
    }

    .carousel-container {
        max-width: 600px;
        max-height: 600px;
        margin: 2rem 0 0 0;
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }

    .carousel-container img {
        width: 100%;
        border-radius: 15px;
        transition: transform 0.5s ease, filter 0.3s ease;
    }

    .carousel-container img:hover {
        transform: scale(1.03);
        filter: brightness(1.05);
    }

    .btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0,0,0,0.4);
        color: #fff;
        border: none;
        padding: 10px;
        cursor: pointer;
        font-size: 22px;
        border-radius: 50%;
        transition: background 0.3s ease;
        z-index: 10;
    }

    .btn:hover {
        background: rgba(0,0,0,0.7);
    }

    #prev { left: 15px; }
    #next { right: 15px; }

    /* PORQUÉ ELEGIRNOS */
    .razones {
        padding: 4rem 8%;
        background: #ffffff;
        text-align: center;
    }

    .razones h2 {
        font-size: 1.8rem;
        font-weight: bold;
        color: #3b2a2a;
        margin-bottom: 3rem;
    }

    .razones h2 span {
        color: #a83250;
        font-style: italic;
    }

    .razones-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        max-width: 900px;
        margin: 0 auto;
    }

    .razon-card {
        background: #fff5f5;
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        border: 1px solid #f0dede;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }

    .razon-icono {
        font-size: 2.5rem;
        display: block;
        margin-bottom: 1rem;
        transition: transform 0.3s ease;
    }

    .razon-card:hover .razon-icono {
        transform: scale(1.3) rotate(10deg);
    }

    .razon-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(168,50,80,0.2);
    }

    .razon-icono {
        font-size: 2.5rem;
        display: block;
        margin-bottom: 1rem;
    }

    .razon-card h3 {
        color:#a83250;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }

    .razon-card p {
        color: #555;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    
    /* MAPA */
    .seccion-mapa {
        padding: 4rem 8%;
        background: #faedf8;
    }

    .seccion-mapa h2{
        font-family: 'Dancing Script', cursive;
        font-size: 2.5rem;
        color: #3b2a2a;
        margin-bottom: 2rem;
        text-align: center;    
    }

    .map {
        width: 60%;
        height: 650px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        margin-top: 2rem;
        margin: 2rem 0 0 0;
    }

    .map-wrapper {
        display: flex;
        justify-content: center;  
        margin: 2rem 0;
    }

    /* REDES SOCIALES */

    .redes {
        padding: 3rem 8%;
        background: #fdf0f0;
        text-align: center;
    }

    .redes h2 {
        font-size: 1.5rem;
        color: #3b2a2a;
        margin-bottom: 1.5rem;
    }

    .redes-iconos {
        display: flex;
        justify-content: center;
        gap: 1rem;
    }

    .red-instagram {
        background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 1.2rem;
    }

    /* BANNER CTA */
    .banner2-cta {
        padding: 2.5rem 6%;
        background: #a83250;
        text-align: center;
        color: white;
    }

    .banner2-cta h2 {
        font-family: 'Dancing Script', cursive;
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .cta2-btn {
        display: inline-block;
        padding: 12px 28px;
        border: 2px solid white;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .cta2-btn:hover {
        background: white;
        color: #80c752;
    }


     /* BANNER PEDIDO */
    .banner-cta {
        padding: 2.5rem 6%;
        background: #a83250;
        text-align: center;
        color: white;
    }

    .banner-cta h2 {
        font-family: 'Dancing Script', cursive;
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .cta-btn {
        display: inline-block;
        padding: 12px 28px;
        border: 2px solid white;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .cta-btn:hover {
        background: white;
        color: #80c752;
    }

    /* FOOTER */
    footer {
        padding: 3rem 8%;
        background: white;
        text-align: center;
        border-top: 1px solid #eee;
    }

    footer h3 {
        font-family: 'Dancing Script', cursive;
        font-size: 1.8rem;
        color: #a83250;
        margin-bottom: 0.5rem;
    }

    footer p {
        color: #555;
        font-size: 0.9rem;
    }

    .footer-contacto {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin: 1.5rem 0;
        color: #3b2a2a;
        font-size: 0.9rem;
    }

    .footer-bottom {
        border-top: 1px solid #eee;
        padding-top: 1rem;
        margin-top: 1rem;
        color: #aaa;
        font-size: 0.8rem;
    }

    /* SERVICIOS */
    .servicios {
        padding: 4rem 8%;
        background: white;
        text-align: center;
    }

    .servicios h2 {
        font-size: 1.8rem;
        font-weight: bold;
        color: #3b2a2a;
        margin-bottom: 3rem;
    }

    .servicios h2 span {
        color: #a83250;
        font-style: italic;
    }

    .servicios-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 1.5rem;
        max-width: 1000px;
        margin: 0 auto;
    }

    .servicio-card {
        background: #fff5f5;
        border-radius: 12px;
        padding: 2rem;
        text-align: left;
        border: 1px solid #f0dede;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .servicio-card h3 {
        color: #a83250;
        font-size: 1.2rem;
        margin-bottom: 1rem;
    }

    .servicio-card p {
        color: #555;
        line-height: 1.7;
        font-size: 0.95rem;
    }

    .servicio-btn {
        display: inline-block;
        margin-top: 1rem;
        padding: 8px 20px;
        background-color: #a83250;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .servicio-btn:hover {
        background-color: #8a2640;
        transform: translateY(-2px);
    }

    /* CONTACTO */
    .contacto-seccion {
        display: flex;
        gap: 4rem;
        padding: 4rem 8%;
        background: white;
        align-items: flex-start;
    }

    .contacto-info {
        flex: 1;
    }

    .contacto-info h2 {
        font-size: 2rem;
        font-weight: bold;
        color: #3b2a2a;
        margin-bottom: 1rem;
    }

    .contacto-info h2 span {
        color: #a83250;
        font-style: italic;
    }

    .contacto-info > p {
        color: #555;
        margin-bottom: 1.5rem;
        line-height: 1.7;
    }

    .contacto-dato {
        padding: 0.8rem 0;
    }

    .contacto-dato strong {
        color: #3b2a2a;
        display: block;
        margin-bottom: 0.3rem;
    }

    .contacto-dato p {
        color: #555;
        margin: 0;
    }

    .contacto-redes {
        display: flex;
        gap: 1rem;
        margin-top: 0.5rem;
    }

    .contacto-mapa {
        flex: 1;
    }

    .contacto-mapa .map {
        width: 100%;
        height: 500px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }

    hr {
        border: none;
        border-top: 1px solid #eee;
    }
    </style>
</head>
<body>

    <!-- NAV -->
    <nav>
        <div class="nav-logo">
            <span>Carmen Artesanía Floral</span>
        </div>

        <div class="nav-links">
            <a href="{{ route('inicio') }}">Inicio</a>
            <a href="{{ route('servicios') }}">Servicios</a>
            <a href="{{ route('contacto') }}">Contacto</a>
        </div>
    </nav>

    @yield('content')
    
    <!-- FOOTER -->
    <footer>
        <h3>Carmen Artesanía Floral</h3>
        <p>Arreglos florales para todas las ocasiones y decoración para tu hogar. Floristería en Burgos.</p>
        <div class="footer-contacto">
            <span>📍 Calle Duque de Frías, 25A, 09006, Burgos</span>
            <span>📞 000 000 000</span>
            <span>✉️ carmen@email.com</span>
        </div>
        <div class="footer-bottom">
            <p>© 2025 Carmen Artesanía Floral</p>
        </div>
    </footer>

</body>
</html>