@extends('layouts.app')

@section('content')


    <!-- HERO -->
    <section class="hero" style="background-image: url('{{ asset('img/TIENDA/fotoescaparate.jpg') }}')">
        <div class="hero-texto">
            <h1>Floristería y decoración<br>en Burgos</h1>
            <p>Porque las flores tienen mucho que decir.</p>
            <a href="{{ route('flores') }}" class="hero-btn">Ver nuestras flores →</a>
        </div>
    </section>

    <!-- QUIENES SOMOS -->
    <section class="about">
            <div class="about-texto">
                <h2>Carmen Artesanía Floral<br></h2>
                <p> Una floristería con más de 30 años de experiencia.
                Realizamos ramos, centros, decoraciones con creatividad y 
                pasión necesaria para cada ocsasión.</p>
                <p>Una floristería cercana, donde te aconsejamos en 
                tus dudas y tengas la mejor elección.</p>
                    
            </div>
            <div class="about-imagen">
                <img src="{{ asset('img/TIENDA/fotoprincipal.jpg') }}" alt="Floristería Carmen">
            </div>
    </section>

    <!-- CARRUSEL -->
    <section class="seccion-tienda">
        <h2>¡Conoce la floristería!</h2>
        <div class="tienda-contenido">
            <div class="carousel-container">
                <button id="prev" class="btn">&#10094;</button>
                <img id="carousel-img" src="{{ asset('img/TIENDA/tiendainterior1.jpg') }}" alt="Tienda">
                <button id="next" class="btn">&#10095;</button>
            </div>
            <div class="tienda-texto">
                <h3 id="tienda-titulo">Un espacio lleno de vida</h3>
                <p id="tienda-descripcion">Entra en Carmen Artesanía Floral y déjate envolver por el aroma y la belleza de nuestras flores.</p>
            </div>
        </div>
    </section>

    <script>
        const images = [
            "{{ asset('img/TIENDA/tiendainterior1.jpg') }}",
            "{{ asset('img/TIENDA/tiendainterior2.jpg') }}",
            "{{ asset('img/TIENDA/tiendainterior4.jpg') }}",
            "{{ asset('img/TIENDA/tiendainterior5.jpg') }}",
        ];

        const textos = [
            { titulo: "Un espacio lleno de vida", descripcion: "Entra en Carmen Artesanía Floral y déjate envolver por el aroma y la belleza de nuestras flores." },
            { titulo: "Flores para cada ocasión", descripcion: "Ramos, centros y decoraciones únicas para bodas, cumpleaños o simplemente para alegrar el día." },
            { titulo: "Creatividad y pasión", descripcion: "Cada arreglo está hecho con mimo y dedicación, pensando en ti y en quien lo va a recibir." },
            { titulo: "Tu floristería en Burgos", descripcion: "Más de 30 años cuidando cada detalle floral con el mismo amor y profesionalidad de siempre." },
        ];

        let index = 0;
        const img = document.getElementById('carousel-img');
        const titulo = document.getElementById('tienda-titulo');
        const descripcion = document.getElementById('tienda-descripcion');

        function actualizarCarrusel() {
            img.src = images[index];
            titulo.textContent = textos[index].titulo;
            descripcion.textContent = textos[index].descripcion;
        }

        document.getElementById('next').onclick = () => {
            index = (index + 1) % images.length;
            actualizarCarrusel();
        };

        document.getElementById('prev').onclick = () => {
            index = (index - 1 + images.length) % images.length;
            actualizarCarrusel();
        };
    </script>

    <!-- PORQUÉ ELEGIRNOS -->
    <section class="razones">
        <h2>Porqué elegir a <span>Carmen Artesanía Floral</span></h2>

        <div class="razones-grid">
            <div class="razon-card">
                <span class="razon-icono">💬</span>
                <h3>Atención al detalle</h3>
                <p>Te atendemos de forma personalizada,<strong> dándote nuestros consejos</strong> para que tu experiencia sea la mejor posible.</p>
            </div>
            <div class="razon-card">
                <span class="razon-icono">🌸</span>
                <h3>Flores de temporada</h3>
                <p>Tenemos flor de máxima calidad<strong> colores vivos </strong> y la mejor textura posible.</p>
            </div>
            <div class="razon-card">
                <span class="razon-icono">🎨</span>
                <h3>Creatividad en cada encargo</h3>
                <p>Cada composición es única<strong> combinando color y estilo</strong> para sorprender.</p>
            </div>
            <div class="razon-card">
                <span class="razon-icono">🌿</span>
                <h3>Variedad y profesionalismo</h3>
                <p>Amplia gama de <strong> flores y productos florales</strong> para elegir con servicio eficiente.</p>
            </div>
        </div>
    </section>

    <!-- REDES SOCIALES -->
    <section class="redes">
        <h2> ¡Síguenos en nuestras redes sociales! </h2>
        <div class="redes-iconos">
            <a href="https://www.instagram.com/carmenartesaniafloral/" target="_blank" class="red-instagram">📷</a>
        </div>
    </section>

    <!-- BANNER CTA -->
    <section class="banner-cta">
        <h2>Busca tu encargo perfecto<br>en Carmen Artesanía Floral</h2>
        <a href="{{ route('contacto') }}" class="cta-btn">Realizar encargo →</a>
    </section>














