
@extends('layouts.app')

@section('content')

    <!-- HERO FLORES -->
    <section class="hero" style="background-image: url('{{ asset('img/FLORES/flor1.jpg') }}')">
        <div class="hero-texto">
            <h1>Nuestras decoraciones</h1>
            <p>Descubre cómo decoramos diferentes celebraciones</p>
        </div>
    </section>

    <!-- CATÁLOGO -->
    <section class="catalogo">
        <h2>Diferentes <span>decoraciones</span> que realizamos</h2>

        <div class="catalogo-grid">

            <!-- TARJETA IGLESIA -->
            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/CELEBRACIONES/cele2.jpg') }}",
                    "{{ asset('img/CELEBRACIONES/cele3.jpg') }}",
                    "{{ asset('img/CELEBRACIONES/cele4.jpg') }}"
                ], "Iglesia")'>

                <img src="{{ asset('img/CELEBRACIONES/cele2.jpg') }}" alt="Iglesia">
                <p>Iglesia</p>
            </div>

            <!-- TARJETA BODAS -->
            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/CELEBRACIONES/cele2.jpg') }}",
                    "{{ asset('img/CELEBRACIONES/cele3.jpg') }}",
                    "{{ asset('img/CELEBRACIONES/cele4.jpg') }}"
                ], "Bodas")'>

                <img src="{{ asset('img/BODAS/cele2.jpg') }}" alt="Bodas">
                <p>Bodas</p>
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