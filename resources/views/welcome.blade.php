<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Earbuds Pro X5 - Pre-Venta Oficial</title>

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1a2234, #0f1624);
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            color: #fff;
        }

        .landing-container {
            max-width: 950px;
            margin: 70px auto;
            background: rgba(22, 29, 45, 0.92);
            padding: 60px 50px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(255,255,255,0.04);
        }

        .landing-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #ffffff;
        }

        .landing-sub {
            font-size: 1.15rem;
            color: #d1d1d1;
            line-height: 1.6;
            max-width: 720px;
            margin: 0 auto 35px auto;
        }

        .product-image {
            width: 300px;
            margin: 25px auto 40px auto;
            display: block;
            filter: drop-shadow(0 12px 20px rgba(0,0,0,0.45));
        }

        .benefits-section {
            margin-top: 50px;
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .benefit-card {
            width: 260px;
            background: rgba(255,255,255,0.06);
            padding: 25px 20px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(0,0,0,0.35);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .benefit-icon {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .benefit-title {
            font-size: 1.1rem;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .benefit-text {
            font-size: 0.95rem;
            color: #cfcfcf;
        }

        .btn-main {
            background: linear-gradient(135deg, #8e2de2, #4a00e0);
            padding: 16px 38px;
            font-size: 1.13rem;
            font-weight: 600;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: 0.25s ease;
            box-shadow: 0 6px 15px rgba(78, 0, 224, 0.45);
            margin-top: 20px;
        }

        .btn-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(78, 0, 224, 0.6);
        }

        .admin-link {
            display: inline-block;
            margin-top: 25px;
            font-size: 0.9rem;
            color: #b1b1b1;
            text-decoration: none;
            transition: 0.2s;
        }

        .admin-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="landing-container">

        <h1 class="landing-title">
            Earbuds Pro X5 🎧
        </h1>

        <p class="landing-sub">
            Sonido envolvente, batería de larga duración y diseño premium. <br>
            ¡Regístrate en la pre-venta y obtén un <strong>descuento exclusivo</strong> por tiempo limitado!
        </p>

        <!-- Imagen del Producto -->
        <div style="display: flex; justify-content: center; width: 100%;">
            <img src="{{ asset('images/product.png') }}" class="product-image" alt="Earbuds Pro X5">
        </div>

        <!-- Botón -->
        <a href="{{ route('preventas.create') }}" class="btn-main">
            ¡Quiero mi Descuento!
        </a>

        <!-- Beneficios -->
        <div class="benefits-section">
            
            <div class="benefit-card">
                <div class="benefit-icon">🔋</div>
                <div class="benefit-title">Batería de 48 Horas</div>
                <div class="benefit-text">
                    Disfruta de tu música por días sin necesidad de recargar constantemente.
                </div>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">🎵</div>
                <div class="benefit-title">Sonido HD Premium</div>
                <div class="benefit-text">
                    Graves intensos y agudos definidos gracias a su tecnología de alta fidelidad.
                </div>
            </div>

        </div>

        <a href="/admin" class="admin-link">
            Acceso a Administración
        </a>

    </div>

</body>
</html>
