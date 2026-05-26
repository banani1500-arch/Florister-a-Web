
@extends('layouts.app')

@section('content')

    <!-- HERO FLORES -->
    <section class="hero" style="background-image: url('{{ asset('img/DECORACIONES/decoraciones1.jpg') }}')">
        <div class="hero-texto">
            <h1>!Decoraciones para tú hogar¡</h1>
            <p>Estas son algunas de las decoraciones que hemos realizado</p>
        </div>
    </section>

    <!-- CATÁLOGO -->
    <section class="catalogo">
        <h2>Diferentes <span> decoraciones </span> para complementar tú hogar</h2>

        <div class="catalogo-grid">

            <!-- TARJETA CORONAS -->
            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/DECORACIONES/decoraciones1.jpg') }}",
                ], "Decoración 1")'>

                <img src="{{ asset('img/DECORACIONES/decoraciones1.jpg') }}" alt="Decoración">
                <p>Decoración 1</p>
            </div>

            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/DECORACIONES/decoraciones2.jpg') }}",
                ], "Decoración 2")'>

                <img src="{{ asset('img/DECORACIONES/decoraciones2.jpg') }}" alt="Decoraciones">
                <p>Decoración 2</p>
            </div>

            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/DECORACIONES/decoraciones3.jpg') }}",
                ], "Decoración 3")'>

                <img src="{{ asset('img/DECORACIONES/decoraciones3.jpg') }}" alt="Decoraciones">
                <p>Decoración 3</p>
            </div>

            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/DECORACIONES/decoraciones4.jpg') }}",
                ], "Decoración 4")'>

                <img src="{{ asset('img/DECORACIONES/decoraciones4.jpg') }}" alt="Decoraciones">
                <p>Decoración 4</p>
            </div>

            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/DECORACIONES/decoraciones5.jpg') }}",
                ], "Decoración 5")'>

                <img src="{{ asset('img/DECORACIONES/decoraciones5.jpg') }}" alt="Decoraciones">
                <p>Decoración 5</p>
            </div>

            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/DECORACIONES/decoraciones6.jpg') }}",
                ], "Decoración 6")'>

                <img src="{{ asset('img/DECORACIONES/decoraciones6.jpg') }}" alt="Decoraciones">
                <p>Decoración 6</p>
            </div>

            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/DECORACIONES/decoraciones7.jpg') }}",
                ], "Decoración 7")'>

                <img src="{{ asset('img/DECORACIONES/decoraciones7.jpg') }}" alt="Decoraciones">
                <p>Decoración 7</p>
            </div>
        </div>
    </section>

    <!-- MODAL -->
    <div id="modal-flor"
        onclick="cerrarModal()"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
                background:rgba(0,0,0,0.8); z-index:999;
                justify-content:center; align-items:center;">

        <div style="text-align:center;" onclick="event.stopPropagation()">

            <div id="modal-galeria"
                style="display:flex; gap:15px; flex-wrap:wrap; justify-content:center;">
            </div>

            <p id="modal-nombre"
            style="color:white; font-family:'Dancing Script',cursive;
                    font-size:2rem; margin-top:1rem;">
            </p>

            <button onclick="cerrarModal()"
                    style="padding:8px 20px; background:#a83250;
                        color:white; border:none; border-radius:8px;
                        cursor:pointer; margin-top:0.5rem;">
                Cerrar
            </button>

        </div>
    </div>

    <script>

        function abrirModal(imagenes, nombre) {

            // Mostrar nombre
            document.getElementById('modal-nombre').textContent = nombre;

            // Contenedor galería
            let galeria = document.getElementById('modal-galeria');

            // Limpiar imágenes anteriores
            galeria.innerHTML = '';

            // Crear imágenes
            imagenes.forEach(src => {

                let img = document.createElement('img');

                img.src = src;

                img.style.maxWidth = '250px';
                img.style.borderRadius = '12px';

                galeria.appendChild(img);
            });

            // Mostrar modal
            document.getElementById('modal-flor').style.display = 'flex';
        }

        function cerrarModal() {
            document.getElementById('modal-flor').style.display = 'none';
        }

    </script>

@endsection