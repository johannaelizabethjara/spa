<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería del Spa</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 3rem;
            margin-bottom: 15px;
            font-weight: 300;
        }
        
        .header p {
            color: #7f8c8d;
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }
        
        .image-carousel {
            width: 100%;
            overflow-x: auto;
            white-space: nowrap;
            padding: 40px 20px;
            scrollbar-width: thin;
            -ms-overflow-style: none;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .image-carousel::-webkit-scrollbar {
            height: 12px;
        }
        
        .image-carousel::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 6px;
        }
        
        .image-carousel::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            margin: 0 20px;
        }
        
        .carousel-container {
            display: inline-flex;
            gap: 30px;
            padding: 0 15px;
        }
        
        .carousel-image {
            width: 380px;
            height: 280px;
            object-fit: cover;
            border-radius: 15px;
            flex-shrink: 0;
            transition: all 0.4s ease;
            border: 3px solid transparent;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }
        
        .carousel-image:hover {
            transform: scale(1.08) translateY(-8px);
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .navigation-buttons {
            text-align: center;
            margin-top: 40px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        
        .nav-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 18px 35px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            min-width: 150px;
        }
        
        .nav-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
        }
        
        .nav-btn:active {
            transform: translateY(0);
        }
        
        .instructions {
            text-align: center;
            margin-top: 30px;
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .instructions p {
            margin: 5px 0;
        }
        
        .loading {
            display: inline-block;
            width: 380px;
            height: 280px;
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            border-radius: 15px;
            animation: loading 1.5s infinite;
        }
        
        @keyframes loading {
            0% { background-position: -200px 0; }
            100% { background-position: 200px 0; }
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px 15px;
            }
            
            .header h1 {
                font-size: 2.2rem;
            }
            
            .carousel-image {
                width: 300px;
                height: 220px;
            }
            
            .navigation-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .nav-btn {
                width: 200px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✨ Galería de Nuestro Spa</h1>
            <p>Explora nuestros servicios y descubre el paraíso de relajación que te espera</p>
        </div>
        
        <div class="image-carousel" id="carousel">
            <div class="carousel-container">
                @foreach($images as $image)
                    <img src="{{ $image }}" 
                         alt="Imagen del Spa" 
                         class="carousel-image"
                         loading="lazy"
                         onload="this.style.opacity='1'"
                         onerror="this.src='https://via.placeholder.com/380x280/667eea/white?text=Imagen+No+Cargada'">
                @endforeach
            </div>
        </div>
        
        <div class="navigation-buttons">
            <button class="nav-btn" onclick="scrollCarousel(-400)">
                ← Anterior
            </button>
            <button class="nav-btn" onclick="scrollCarousel(400)">
                Siguiente →
            </button>
        </div>
        
        <div class="instructions">
            <p>🖱️ Usa la rueda del mouse para desplazarte horizontalmente</p>
            <p>⌨️ Presiona las flechas ← → del teclado para navegar</p>
            <p>📱 Desliza con el dedo en dispositivos móviles</p>
        </div>
    </div>

    <script>
        function scrollCarousel(amount) {
            const carousel = document.getElementById('carousel');
            carousel.scrollBy({
                left: amount,
                behavior: 'smooth'
            });
        }
        
        // Smooth scroll con rueda del mouse
        document.getElementById('carousel').addEventListener('wheel', function(e) {
            if (e.deltaY !== 0) {
                e.preventDefault();
                this.scrollLeft += e.deltaY * 2;
            }
        });
        
        // Navegación con teclado
        document.addEventListener('keydown', function(e) {
            const carousel = document.getElementById('carousel');
            if (e.key === 'ArrowLeft') {
                scrollCarousel(-400);
            } else if (e.key === 'ArrowRight') {
                scrollCarousel(400);
            }
        });
        
        // Touch events para móviles
        let touchStartX = 0;
        const carousel = document.getElementById('carousel');
        
        carousel.addEventListener('touchstart', function(e) {
            touchStartX = e.touches[0].clientX;
        });
        
        carousel.addEventListener('touchmove', function(e) {
            if (Math.abs(e.touches[0].clientX - touchStartX) > 50) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>