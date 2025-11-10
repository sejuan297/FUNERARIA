<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funeraria Luz Eterna</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <header class="navbar">
        <div class="logo">FUNERARIA LUZ ETERNA</div>
        <nav>
            <ul>
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#conocenos">Conócenos</a></li>
                <li><a href="#servicios">Servicios</a></li>
                <li><a href="#pagos">Pagos y Seguros</a></li>
                <li><a href="#contacto">Contacto</a></li>
                <li><a href="#acceso">Acceso</a></li>
            </ul>
        </nav>
    </header>

    <!-- ===== SECCIÓN INICIO ===== -->
    <section id="inicio" class="inicio">
        <div class="contenido animate-fade">
            <h1>Bienvenido a <span>Luz Eterna</span></h1>
            <p>Brindamos acompañamiento, serenidad y respeto en los momentos más difíciles.</p>
            <button id="btnVerServicios">Ver nuestros servicios</button>
        </div>
    </section>

    <!-- ===== SECCIÓN ACCESO (LOGIN) ===== -->
    <section id="acceso" class="animate-scroll">
        <h2>Acceso</h2>
        <div class="tabs">
            <div class="tab-buttons">
                <button class="tab-button active" data-tab="#tab-usuario">Usuario</button>
                <button class="tab-button" data-tab="#tab-admin">Administrador</button>
            </div>
            <div class="tab-panels">
                <div id="tab-usuario" class="tab-panel active">
                    <div class="form-container">
                        <h3>Ingreso de Usuario</h3>
                        <a href="{{ route('login') }}" style="display:block"><button type="button">Ir a Iniciar Sesión</button></a>
                        <p>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a></p>
                    </div>
                </div>
                <div id="tab-admin" class="tab-panel">
                    <div class="form-container">
                        <h3>Ingreso de Administrador</h3>
                        <a href="{{ route('login') }}" style="display:block"><button type="button">Ir a Iniciar Sesión (Admin)</button></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECCIÓN CONÓCENOS ===== -->
    <section id="conocenos" class="conocenos animate-scroll">
        <h2>Conócenos</h2>
        <p>
            En <strong>Funeraria Luz Eterna</strong> creemos que cada despedida merece ser 
            un homenaje lleno de paz, amor y dignidad. Nuestro compromiso es acompañar a las 
            familias con calidez humana, profesionalismo y respeto, en cada etapa del proceso.
        </p>
    </section>

    <!-- ===== SECCIÓN SERVICIOS ===== -->
    <section id="servicios" class="servicios oculto">
        <h2 class="animate-scroll">Nuestros Servicios</h2>
        <div class="servicios-container">
            <div class="servicio-card animate-scroll">
                <img src="{{ asset('img/velacion.svg') }}" alt="Sala de velación">
                <h3>Sala de Velación</h3>
                <p>Espacios acogedores diseñados para ofrecer serenidad y acompañamiento.</p>
            </div>

            <div class="servicio-card animate-scroll">
                <img src="{{ asset('img/mascotas.svg') }}" alt="Servicio para mascotas">
                <h3>Servicio Funerario para Mascotas</h3>
                <p>Un último adiós con respeto y amor a quienes nos acompañaron incondicionalmente.</p>
            </div>

            <div class="servicio-card animate-scroll">
                <img src="{{ asset('img/cremacion.svg') }}" alt="Cremación">
                <h3>Servicio de Cremación</h3>
                <p>Opciones personalizadas para la despedida, garantizando un proceso digno.</p>
            </div>

            <div class="servicio-card animate-scroll">
                <img src="{{ asset('img/flores.svg') }}" alt="Arreglos florales">
                <h3>Arreglos Florales</h3>
                <p>Diseños florales delicados y elegantes para honrar la memoria de los seres queridos.</p>
            </div>
        </div>
    </section>

    <!-- ===== SECCIÓN PAGOS Y SEGUROS ===== -->
    <section id="pagos" class="pagos animate-scroll">
        <h2>Pagos y Seguros</h2>
        <div class="pagos-container">
            <div class="pago-card animate-scroll">
                <img src="{{ asset('img/pagos.svg') }}" alt="Pagos en línea">
                <h3>Pagos en Línea</h3>
                <p>Realiza tus pagos de manera rápida y segura desde cualquier lugar.</p>
            </div>

            <div class="pago-card animate-scroll">
                <img src="{{ asset('img/contrato.svg') }}" alt="Consulta tu contrato">
                <h3>Consulta tu Contrato</h3>
                <p>Accede fácilmente a los detalles de tu contrato funerario.</p>
            </div>

            <div class="pago-card animate-scroll">
                <img src="{{ asset('img/seguros.svg') }}" alt="Seguros de vida">
                <h3>Seguros de Vida</h3>
                <p>Protege a tu familia con nuestras opciones de seguros personalizados.</p>
            </div>
        </div>
    </section>

    <!-- ===== CONTACTO ===== -->
    <footer id="contacto" class="contacto animate-scroll">
        <h2>Contáctanos</h2>
        <p><strong>Dirección:</strong> Calle de la Paz #123, Medellín</p>
        <p><strong>Teléfono:</strong> +57 300 123 4567</p>
        <p><strong>Correo:</strong> contacto@luzeterna.com</p>
        <p class="copy">© 2025 Funeraria Luz Eterna — Todos los derechos reservados.</p>
    </footer>

    <script>
        // Mostrar servicios al presionar el botón
        document.getElementById('btnVerServicios').addEventListener('click', () => {
            const servicios = document.querySelector('.servicios');
            servicios.classList.remove('oculto');
            servicios.scrollIntoView({ behavior: 'smooth' });
        });

        // Efecto de animación al hacer scroll
        const animados = document.querySelectorAll('.animate-scroll');
        const observar = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.3 });

        animados.forEach(el => observar.observe(el));

        // Tabs Acceso (Usuario / Administrador)
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabPanels = document.querySelectorAll('.tab-panel');
        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                tabButtons.forEach(b => b.classList.remove('active'));
                tabPanels.forEach(p => p.classList.remove('active'));
                btn.classList.add('active');
                const target = document.querySelector(btn.dataset.tab);
                if (target) target.classList.add('active');
            });
        });
    </script>
</body>
</html>
