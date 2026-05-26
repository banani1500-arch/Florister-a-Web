
@extends('layouts.app')

@section('content')

    <!-- HERO FLORES -->
    <section class="hero" style="background-image: url('{{ asset('img/RAMOS/ramo4.jpg') }}')">
        <div class="hero-texto">
            <h1>Un ramo perfecto para cada ocasión</h1>
            <p>Podrás encontrar ejemplos del ramo que y elgir el que más te guste</p>
        </div>
    </section>

    <!-- CATÁLOGO -->
    <section class="catalogo">
        <h2>Diferentes <span>ramos</span> que realizamos</h2>

        <div class="catalogo-grid">

            <!-- TARJETAS RAMOS -->
            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/RAMOS/ramo1.jpg') }}",
                    "{{ asset('img/RAMOS/ramo2.jpg') }}",
                ], "Ramos")'>

                <img src="{{ asset('img/RAMOS/ramo1.jpg') }}" alt="Iglesia">
                <p>Ramo tonos morados</p>
            </div>

            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/RAMOS/ramo3.jpg') }}",
                ], "Ramos")'>

                <img src="{{ asset('img/RAMOS/ramo3.jpg') }}" alt="Iglesia">
                <p>Ramo tonos verdes</p>
            </div>

            <div class="flor-card"
                onclick='abrirModal([
                    "{{ asset('img/RAMOS/ramo5.jpg') }}",
                ], "Ramos")'>

                <img src="{{ asset('img/RAMOS/ramo5.jpg') }}" alt="Iglesia">
                <p>Ramo colores varios</p>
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