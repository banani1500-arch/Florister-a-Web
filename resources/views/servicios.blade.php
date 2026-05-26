@extends('layouts.app')

@section('content')

    <!-- HERO DOS -->
    <section class="hero2" style="background-image: url('{{ asset('img/FLORES/flor5.jpg') }}')">
        <div class="hero2-texto">
            <h1>Ramos, centros, plantas y más <br>en Carmen Artesanía Floral</h1>
            <p>Porque las flores tienen mucho que decir.</p>
            <a href="{{ route('contacto') }}" class="hero2-btn">¡LLAMANOS! →</a>
        </div>
    </section>

    <!-- SERVICIOS -->
    <section class="servicios">
        <h2>Arte floral para <span>todas las ocasiones</span> con Carmen Artesanía Floral</h2>
        <div class="servicios-grid">
            <div class="servicio-card">
                <h3>Celebraciones</h3>
                <p>Decoración floral a medida para diferentes celebraciones: <strong>bodas, confirmaciones, graduaciones, cumpleaños...y más</strong></p>
                <a href="{{ route('celebraciones') }}" class="servicio-btn">Ver ejemplos →</a>
            </div>
            <div class="servicio-card">
                <h3>Funerales</h3>
                <p>Todo tipo de arreglos funerarios adaptados a cada necesidad. Todos los pedidos incluyen <strong>dedicatoria personalizada</strong>.</p>
                <a href="{{ route('funerales') }}" class="servicio-btn">Ver ejemplos →</a>
            </div>
            <div class="servicio-card">
                <h3>Ramos</h3>
                <p><strong>Ramos personalizados para cada ocasión</strong> según tus gustos y presupuesto.</p>
                <a href="{{ route('ramos') }}" class="servicio-btn">Ver ejemplos →</a>
            </div>
            <div class="servicio-card">
                <h3>Centros</h3>
                <p><strong>Centros personalizados tanto para casa cómo para celebraciones</strong> según tus gustos y presupuesto.</p>
                <a href="{{ route('centros') }}" class="servicio-btn">Ver ejemplos →</a>
            </div>
            <div class="servicio-card">
                <h3>Plantas y decoraciones</h3>
                <p><strong>Diferentes decoraciones y plantas para tu hogar</strong> según tus gustos y presupuesto.</p>
                <a href="{{ route('plantasydeco') }}" class="servicio-btn">Ver ejemplos →</a>
            </div>
            <div class="servicio-card">
                <h3>Personalizaciones</h3>
                <p><strong>¿Tienes algún objeto para personalizar con flores o plantas?</strong> !Esta es tú floristería¡</p>
                <a href="{{ route('personalizaciones') }}" class="servicio-btn">Ver ejemplos →</a>
            </div>
        </div>
    </section>


    <!-- RESUMEN SERVICIOS -->
    <section class="resumen">
            <div class="resumen-texto">
                <h2>Aquí podrás encontrar los servicios que más encajen con lo que necesitas<br></h2>
                <p> En Carmen Artesanía Floral, preparamos cada uno de estos 
                    encargos con dedicación y profesionalidad para ofrecerte el mejor servicio.</p>
                <p>Además, como floristería enfocada en la decoración de tu hogar, ofrecemos también flores artificiales, 
                    macetas, figuras, diferentes plantas decorativas...¡Y más!</p>
                    
            </div>
            <div class="resumen-imagen">
                <img src="{{ asset('img/TIENDA/fotoprincipal.jpg') }}" alt="Floristería Carmen">
            </div>
    </section>

    <!-- IMPORTANCIA -->
    <section class="importancia">
        <div class="importancia-contenido">
            <div class="importancia-titulo">
                <h2>¿Por qué las flores tienen mucho qué decir?</h2>
            </div>
            <div class="importancia-lista">
                <div class="importancia-item">
                    <span>→</span>
                    <p><strong>Conexión con las emociones:</strong> Las flores tienen el poder de transmitir sentimientos que a veces las palabras no pueden expresar.</p>
                </div>
                <div class="importancia-item">
                    <span>→</span>
                    <p><strong>Celebración y recuerdos:</strong> Un ramo o un centro floral crea recuerdos importantes, marca esos días especiales para siempre.</p>
                </div>
                <div class="importancia-item">
                    <span>→</span>
                    <p><strong>Bienestar y armonía:</strong> Tener plantas y flores en el hogar o en espacios de trabajo mejora el estado de ánimo.</p>
                </div>
                <div class="importancia-item">
                    <span>→</span>
                    <p><strong>Arte y creatividad:</strong> Cada arreglo floral es también una expresión de estilo y creatividad, combinando colores, formas y fragancias.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BANNER PEDIDO -->
    <section class="banner2-cta">
        <h2>¿Quieres realizar un encargo o preguntarnos?<br>Llámanos y te atenderemos en lo que necesites</h2>
        <a href="{{ route('contacto') }}" class="cta2-btn">Contacta con nosotros →</a>
    </section>

@endsection