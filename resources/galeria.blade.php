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
            background-color: #f8f9fa;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .header h1 {
            color: #333;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .image-carousel {
            width: 100%;
            overflow-x: auto;
            white-space: nowrap;
            padding: 30px 0;
            scrollbar-width: thin;
            -ms-overflow-style: none;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .image-carousel::-webkit-scrollbar {
            height: 12px;
        }
        
        .image-carousel::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.5);
            border-radius: 6px;
            backdrop-filter: blur(10px);
        }
        
        .image-carousel::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
            border-radius: 6px;
            margin: 0 20px;
        }
        
        .carousel-container {
            display: inline-flex;
            gap: 25px;
            padding: 0 20px;
        }
        
        .carousel-image {
            width: 350px;
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            flex-shrink: 0;
            transition: all 0.3s ease;
            border: 3px solid rgba(255,255,255,0.1);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        
        .carousel-image:hover {
            transform: scale(1.08) translateY(-5px);
            border-color: rgba(255,255,255,0.3);
            box-shadow: 0 12px 35px rgba(0,0,0,0.4);
        }
        
        .navigation-buttons {
            text-align: center;
            margin-top: 30px;
        }
        
        .nav-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            margin: 0 10px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        
        .nav-btn:active {
            transform: translateY(0);
        }
        
        .instructions {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-style: italic;
        }
        
        @media (max-width: 768px) {
            .carousel-image {
                width: 280px;
                height: 200px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎨 Galería de Nuestro Spa</h1>
            <p>Descubre la experiencia única que te espera</p>
        </div>
        
        <div class="image-carousel" id="carousel">
            <div class="carousel-container">
                @foreach($images as $image)
                    <img src="{{ asset('storage/' . $image) }}" 
                         alt="Imagen del Spa" 
                         class="carousel-image"
                         onerror="this.src='https://via.placeholder.com/350x250/667eea/white?text=Imagen+No+Disponible'">
                @endforeach
            </div>
        </div>
        
        <div class="navigation-buttons">
            <button class="nav-btn" onclick="scrollCarousel(-400)">← Anterior</button>
            <button class="nav-btn" onclick="scrollCarousel(400)">Siguiente →</button>
        </div>
        
        <div class="instructions">
            <p>💡 También puedes usar la rueda del mouse o arrastrar para navegar</p>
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
                carousel.scrollBy({ left: -400, behavior: 'smooth' });
            } else if (e.key === 'ArrowRight') {
                carousel.scrollBy({ left: 400, behavior: 'smooth' });
            }
        });
    </script>
</body>
</html>