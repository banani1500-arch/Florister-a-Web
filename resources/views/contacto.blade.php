@extends('layouts.app')

@section('content')
    
    <!-- HERO TRES -->
    <section class="hero3" style="background-image: url('{{ asset('img/FLORES/flores11.jpg') }}')">
        <div class="hero3-texto">
            <h1>¿Quieres realizar un encargo? <br>contacta con Carmen Artesanía Floral.</h1>
            <p>Porque las flores tienen mucho que decir.</p>
            <button onclick="document.getElementById('modal-telefono').style.display='flex'" class="hero-btn">¡LLAMANOS! →</button>
        </div>
    </section>

    <!-- MODAL -->
    <div id="modal-telefono" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:999; justify-content:center; align-items:center;">
        <div style="background:white; padding:2rem; border-radius:12px; text-align:center; max-width:300px;">
            <h3 style="color:#a83250; font-family:'Dancing Script',cursive; font-size:1.8rem;">📞 Llámanos</h3>
            <p style="font-size:1.5rem; font-weight:bold; color:#3b2a2a; margin:1rem 0;">000 000 000</p>
            <p style="color:#555; font-size:0.9rem;">De lunes a viernes 9:00-14:00 y 16:00-20:30<br>Sábado 9:00-14:00</p>
            <button onclick="document.getElementById('modal-telefono').style.display='none'" style="margin-top:1rem; padding:8px 20px; background:#a83250; color:white; border:none; border-radius:8px; cursor:pointer;">Cerrar</button>
        </div>
    </div>

    <!-- CONTACTO + MAPA -->
    <section class="contacto-seccion">
        <div class="contacto-info">
            <h2>Contacta con tu <span> nosotros</span></h2>
            <p>No dudes en contactarnos para saber más sobre nuestros servicios o hacernos cualquier encargo. ¡Te esperamos!</p>
            
            <div class="contacto-dato">
                <strong>Dirección</strong>
                <p>Calle Duque de Frías, 25, 09006, Burgos</p>
            </div>
            <hr>
            <div class="contacto-dato">
                <strong>Teléfono</strong>
                <p>000 000 000</p>
            </div>
            <hr>
            <div class="contacto-dato">
                <strong>Horario</strong>
                <p>De lunes a viernes de 9:00 a 14:30 y de 17:00 a 19:30.<br>Sábado de 9:00 a 14:00</p>
            </div>
            <hr>
            <div class="contacto-dato">
                <strong>E-mail</strong>
                <p>carmen@email.com</p>
            </div>
            <hr>
            <div class="contacto-dato">
                <strong>Redes Sociales</strong>
                <div class="contacto-redes">
                    <a href="https://www.instagram.com/carmenartesaniafloral/" class="red-instagram">Instagram</a>
                </div>
            </div>
        </div>

        <div class="contacto-mapa">
            <div id="map" class="map"></div>
        </div>
    </section>

    <script>
        function initMap(){
            const ubicacion = {lat: 42.36158627912848, lng: -3.679669493901348}
            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 15,
                center: ubicacion,
            });
            new google.maps.Marker({
                position: ubicacion,
                map: map,
                title: "Carmen Artesanía Floral"
            })
        }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap" async defer></script>
    
@endsection