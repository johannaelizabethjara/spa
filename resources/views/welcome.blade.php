<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spa de Confiar - Bienestar y Belleza</title>
    <style>
        /* Reset básico para asegurar consistencia entre navegadores */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Establecer altura completa para html y body */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden; /* Previene scroll horizontal no deseado */
        }

        /* Contenedor principal con scroll */
        .main-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        }

        /* Hero section */
        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') no-repeat center center/cover;
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: 1.5rem;
            margin-bottom: 2.5rem;
            max-width: 800px;
        }

        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn {
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary {
            background-color: #d4af7a;
            color: white;
            border: 2px solid #d4af7a;
        }

        .btn-primary:hover {
            background-color: #c19a67;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background-color: white;
            color: #333;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* Sección de servicios */
        .services {
            padding: 5rem 2rem;
            background-color: white;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #333;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-img {
            height: 200px;
            background-color: #f8f8f8;
            background-position: center;
            background-size: cover;
        }

        .service-content {
            padding: 1.5rem;
        }

        .service-content h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
        }

        .service-content p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        /* Sección "Sobre nosotros" para hacer la página más larga y permitir scroll */
        .about {
            padding: 5rem 2rem;
            background-color: #f9f9f9;
        }

        .about-content {
            max-width: 1000px;
            margin: 0 auto;
            line-height: 1.8;
            font-size: 1.1rem;
            color: #555;
        }

        /* Testimonios */
        .testimonials {
            padding: 5rem 2rem;
            background-color: white;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 2rem;
        }

        /* Asegurar que el scroll funcione correctamente */
        body.scroll-enabled {
            overflow-y: auto;
            height: auto;
        }

        /* Media queries para responsividad */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.2rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Hero Section -->
        <section class="hero">
            <h1>Bienvenida a tu Spa de Confiar</h1>
            <p>Descubre nuestros servicios exclusivos de belleza y bienestar</p>
            <div class="cta-buttons">
                <a href="#services" class="btn btn-primary">Ver Servicios</a>
                <a href="{{ route('register') }}" class="btn btn-secondary">Registrarse</a>
            </div>
        </section>

        <!-- Servicios Section -->
        <section id="services" class="services">
            <h2 class="section-title">Nuestros Servicios</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-img" style="background-image: url('https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');"></div>
                    <div class="service-content">
                        <h3>Masajes Relajantes</h3>
                        <p>Disfruta de nuestros masajes terapéuticos que te ayudarán a liberar el estrés y tensiones acumuladas.</p>
                        <a href="#" class="btn btn-primary">Reservar ahora</a>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-img" style="background-image: url('https://images.unsplash.com/photo-1596703263926-eb076d243c0f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');"></div>
                    <div class="service-content">
                        <h3>Tratamientos Faciales</h3>
                        <p>Rejuvenece tu piel con nuestros tratamientos faciales personalizados utilizando productos naturales.</p>
                        <a href="#" class="btn btn-primary">Reservar ahora</a>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-img" style="background-image: url('https://images.unsplash.com/photo-1519014816548-bf5fe059798b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');"></div>
                    <div class="service-content">
                        <h3>Terapias Alternativas</h3>
                        <p>Experimenta el equilibrio con nuestras terapias de aromaterapia, acupuntura y reflexología.</p>
                        <a href="#" class="btn btn-primary">Reservar ahora</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section (para permitir scroll) -->
        <section class="about">
            <h2 class="section-title">Sobre Nosotros</h2>
            <div class="about-content">
                <p>En Spa de Confiar, nos dedicamos a proporcionar experiencias de bienestar excepcionales que nutren tu cuerpo, mente y espíritu. Nuestro equipo de terapeutas altamente capacitados utiliza técnicas tradicionales y productos de la más alta calidad para garantizar resultados transformadores.</p>
                <p>Fundado en 2010, nuestro spa ha sido un refugio de tranquilidad para miles de clientes que buscan escapar del ajetreo de la vida cotidiana. Creemos en un enfoque holístico del bienestar, combinando terapias modernas con sabiduría ancestral.</p>
                <p>Nuestro compromiso es ofrecerte un servicio personalizado que se adapte a tus necesidades específicas, creando un ambiente donde puedas relajarte, rejuvenecer y reconectar contigo mismo.</p>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="testimonials">
            <h2 class="section-title">Lo que dicen nuestros clientes</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-content">
                        <h3>María G.</h3>
                        <p>"El mejor spa al que he ido. El masaje fue increíble y el personal muy profesional. Definitivamente volveré."</p>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-content">
                        <h3>Carlos R.</h3>
                        <p>"Una experiencia renovadora. Los tratamientos faciales hicieron maravillas con mi piel. Altamente recomendado."</p>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-content">
                        <h3>Ana L.</h3>
                        <p>"El ambiente es tan tranquilo y relajante. Perfecto para desconectar después de una semana estresante."</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer>
            <p>&copy; 2023 Spa de Confiar. Todos los derechos reservados.</p>
        </footer>
    </div>

    <script>
        // Script para asegurar que el scroll funcione correctamente
        document.addEventListener('DOMContentLoaded', function() {
            // Asegurarse de que el body tenga la clase para permitir scroll
            document.body.classList.add('scroll-enabled');
            
            // Verificar si hay suficiente contenido para el scroll
            if (document.body.scrollHeight > window.innerHeight) {
                console.log('Scroll habilitado - Contenido suficiente');
            } else {
                console.log('Añadiendo contenido adicional para permitir scroll');
                // Podrías añadir más contenido aquí si es necesario
            }
            
            // Smooth scroll para los enlaces internos
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId !== '#') {
                        const targetElement = document.querySelector(targetId);
                        if (targetElement) {
                            targetElement.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>