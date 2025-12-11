<div class="section">

    <h3 class="center-align blue-text text-darken-3">Bienvenido a TradeMaster</h3>
    <p class="center-align grey-text text-darken-1">
        Sistema de gestión para inventarios, compras, ventas y proveedores.
    </p>

    <br>

    <div class="row">
        <div class="col s12 m6">
            <div class="card white">
                <div class="card-content">
                    <span class="card-title blue-text">Nuestra Misión</span>
                    <p>
                        Brindar una plataforma ágil, intuitiva y eficiente para administrar productos,
                        compras y operaciones de manera profesional y confiable.
                    </p>
                </div>
            </div>
        </div>

        <div class="col s12 m6">
            <div class="card white">
                <div class="card-content">
                    <span class="card-title blue-text">Nuestra Visión</span>
                    <p>
                        Convertirnos en el sistema líder de gestión administrativa, ofreciendo
                        herramientas modernas y accesibles para empresas en crecimiento.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <br>

    <h4 class="center-align blue-text text-darken-2">¿Qué ofrece TradeMaster?</h4>

    <div class="row">

        <div class="col s12 m4">
            <div class="card small">
                <div class="card-content center">
                    <i class="material-icons large blue-text">inventory_2</i>
                    <h5>Productos</h5>
                    <p>
                        Catálogo completo, control de stock, movimientos y administración de mercancía.
                    </p>
                </div>
            </div>
        </div>

        <div class="col s12 m4">
            <div class="card small">
                <div class="card-content center">
                    <i class="material-icons large orange-text">support_agent</i>
                    <h5>Asesorías de Negocios</h5>
                    <p>
                        Apoyo estratégico para compras, proveedores y optimización de procesos
                        empresariales.
                    </p>
                </div>
            </div>
        </div>

        <div class="col s12 m4">
            <div class="card small">
                <div class="card-content center">
                    <i class="material-icons large purple-text">assessment</i>
                    <h5>Reportes</h5>
                    <p>
                        Información clara, resúmenes automáticos y análisis para tomar decisiones
                        confiables.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <br>

    <h4 class="center-align blue-text text-darken-2">Tecnología a tu alcance</h4>

    <div class="carousel center-align" style="margin: 0 auto; width: 60%;">

        <a class="carousel-item">
            <img src="https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8c2Ftc3VuZ3xlbnwwfDB8MHx8fDA%3D">
        </a>

        <a class="carousel-item">
            <img src="https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8aXBob25lfGVufDB8MHwwfHx8MA%3D%3D">
        </a>

        <a class="carousel-item">
            <img src="https://images.unsplash.com/photo-1537498425277-c283d32ef9db?q=80&w=878&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
        </a>

        <a class="carousel-item">
            <img src="https://images.unsplash.com/photo-1484704849700-f032a568e944?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8aGVhZHBob25lfGVufDB8MHwwfHx8MA%3D%3D">
        </a>

    </div>

    <br><br>

    <div class="center-align">
        <a href="?controller=product&action=index" class="btn blue darken-3 waves-effect">Ver Productos</a>
    </div>

</div>


<script>
    
    document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('.carousel');
        M.Carousel.init(elems, {
            fullWidth: false,
            indicators: true
        });
    });
</script>