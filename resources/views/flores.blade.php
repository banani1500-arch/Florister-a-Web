
@extends('layouts.app')

@section('content')

    <!-- HERO FLORES -->
    <section class="hero" style="background-image: url('{{ asset('img/FLORES/flor1.jpg') }}')">
        <div class="hero-texto">
            <h1>Nuestras Flores</h1>
            <p>Descubre toda nuestra variedad floral</p>
        </div>
    </section>

    <!-- CATÁLOGO -->
    <section class="catalogo">
        <h2>Las<span> flores</span> que trabajamos</h2>

        <div class="catalogo-grid">

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flor1.jpg') }}', 'Gerberas')">
                <img src="{{ asset('img/FLORES/flor1.jpg') }}" alt="Gerberas">
                <p>Gerberas</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flor2.jpg') }}', 'Rosas')">
                <img src="{{ asset('img/FLORES/flor2.jpg') }}" alt="Rosas">
                <p>Rosas</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flor3.jpg') }}', 'Margaritas violeta')">
                <img src="{{ asset('img/FLORES/flor3.jpg') }}" alt="Margaritas violeta">
                <p>Margaritas violeta</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flor4.jpg') }}', 'Gerbera')">
                <img src="{{ asset('img/FLORES/flor4.jpg') }}" alt="Gerbera">
                <p>Gerbera rosa</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flor5.jpg') }}', 'Gerbera')">
                <img src="{{ asset('img/FLORES/flor5.jpg') }}" alt="Gerbera">
                <p>Gerbera blanca/fucsia</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flor6.jpg') }}', 'Girasoles')">
                <img src="{{ asset('img/FLORES/flor6.jpg') }}" alt="Girasoles">
                <p>Girasoles</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flor7.jpg') }}', 'Paniculata blanca')">
                <img src="{{ asset('img/FLORES/flor7.jpg') }}" alt="Paniculata blanca">
                <p>Paniculata Blanca/azul</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flor8.jpg') }}', 'Gerbera')">
                <img src="{{ asset('img/FLORES/flor8.jpg') }}" alt="Gerbera">
                <p>Gerbera amarilla claro</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flores9.jpg') }}', 'Alelí')">
                <img src="{{ asset('img/FLORES/flores9.jpg') }}" alt="Alelí">
                <p>Alelí violeta</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flores10.jpg') }}', 'Flores')">
                <img src="{{ asset('img/FLORES/flores10.jpg') }}" alt="Flores">
                <p>Flores varias</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flores11.jpg') }}', 'Margaritas')">
                <img src="{{ asset('img/FLORES/flores11.jpg') }}" alt="Margaritas">
                <p>Margarita amarilla</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flores12.jpg') }}', 'Rosas')">
                <img src="{{ asset('img/FLORES/flores12.jpg') }}" alt="Rosas">
                <p>Rosas bicolor</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flores13.jpg') }}', 'Crisantemo')">
                <img src="{{ asset('img/FLORES/flores13.jpg') }}" alt="Crisantemo">
                <p>Crisantemo</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flores14.jpg') }}', 'Lilium Oriental')">
                <img src="{{ asset('img/FLORES/flores14.jpg') }}" alt="Lilium Oriental">
                <p>Lilium Oriental</p>
            </div>

            <div class="flor-card" onclick="abrirModal('{{ asset('img/FLORES/flores15.jpg') }}', 'Anastasia')">
                <img src="{{ asset('img/FLORES/flores15.jpg') }}" alt="Anastasia">
                <p>Anastasia</p>
            </div>
        </div>
    </section>

    <!-- MODAL -->
    <div id="modal-flor" onclick="cerrarModal()" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:999; justify-content:center; align-items:center;">
        <div style="text-align:center;" onclick="event.stopPropagation()">
            <img id="modal-img" src="" style="max-width:90vw; max-height:80vh; border-radius:12px;">
            <p id="modal-nombre" style="color:white; font-family:'Dancing Script',cursive; font-size:2rem; margin-top:1rem;"></p>
            <button onclick="cerrarModal()" style="padding:8px 20px; background:#a83250; color:white; border:none; border-radius:8px; cursor:pointer; margin-top:0.5rem;">Cerrar</button>
        </div>
    </div>

    <script>
        function abrirModal(src, nombre) {
            document.getElementById('modal-img').src = src;
            document.getElementById('modal-nombre').textContent = nombre;
            document.getElementById('modal-flor').style.display = 'flex';
        }

        function cerrarModal() {
            document.getElementById('modal-flor').style.display = 'none';
        }
    </script>

@endsection