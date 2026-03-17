<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FDK - Fast Data Keys</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fd;
            color: #0b1a33;
            line-height: 1.5;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR - Premium */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: sticky;
            top: 0;
            background: #0c1425;
            color: #fff;
            padding: 32px 20px;
            box-shadow: 25px 0 30px -20px rgba(0,0,0,0.2);
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        .logo {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 45px;
            padding-left: 6px;
            letter-spacing: -0.3px;
            color: #fff;
            position: relative;
        }

        .logo span {
            font-weight: 400;
            font-size: 13px;
            display: block;
            color: #8b9bb5;
            margin-top: 6px;
            letter-spacing: 0.2px;
            opacity: 0.8;
        }

        .menu a {
            display: flex;
            align-items: center;
            color: #b1c3df;
            text-decoration: none;
            padding: 15px 18px;
            margin-bottom: 8px;
            border-radius: 14px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 15px;
            background: transparent;
        }

        .menu a:hover {
            background: #1f2b40;
            color: #fff;
            transform: translateX(5px);
        }

        .menu a.active {
            background: #2463eb;
            color: white;
            font-weight: 600;
            box-shadow: 0 10px 20px -8px #1e3f8a;
        }

        /* CONTENT - Premium */
        .content {
            flex: 1;
            padding: 35px;
            transition: padding 0.3s ease;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 26px;
            box-shadow: 0 20px 35px -12px rgba(0,20,40,0.05);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 25px 40px -15px rgba(0,20,60,0.1);
            transform: translateY(-2px);
        }

        h1 {
            margin-top: 0;
            font-weight: 600;
            color: #0a1a2f;
            font-size: 32px;
            letter-spacing: -0.4px;
            margin-bottom: 20px;
        }

        /* Menu toggle button - caché par défaut */
        .menu-toggle {
            display: none;
            background: transparent;
            border: 1px solid #334153;
            border-radius: 8px;
            color: #b1c3df;
            cursor: pointer;
            font-size: 20px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .menu-toggle:hover {
            background: #1f2b40;
            color: #fff;
        }

        /* TABLETTE */
        @media screen and (max-width: 1024px) {
            .sidebar {
                width: 240px;
                padding: 28px 16px;
            }
            
            .content {
                padding: 28px;
            }
            
            .card {
                padding: 28px;
            }
            
            h1 {
                font-size: 28px;
            }
        }

        /* MOBILE */
        @media screen and (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 20px 24px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                background: #0c1425;
            }
            
            .logo {
                margin-bottom: 0;
                font-size: 24px;
                flex: 1;
            }
            
            .logo span {
                display: inline-block;
                margin-left: 8px;
                font-size: 12px;
            }

            .menu-toggle {
                display: block;
            }
            
            .menu {
                display: none;
                flex-wrap: wrap;
                gap: 8px;
                margin-top: 15px;
                width: 100%;
                order: 3;
            }

            .menu.show {
                display: flex;
            }
            
            .menu a {
                margin-bottom: 0;
                padding: 12px 20px;
                font-size: 14px;
                flex: 1 1 auto;
                text-align: center;
                justify-content: center;
                border-radius: 40px;
                background: #1a2538;
            }
            
            .menu a:hover {
                transform: translateY(-2px);
                background: #2a374f;
            }
            
            .menu a.active {
                background: #2463eb;
            }
            
            .content {
                padding: 24px;
            }
            
            .card {
                padding: 24px;
                border-radius: 22px;
            }
            
            h1 {
                font-size: 26px;
            }
        }

        /* PETIT MOBILE */
        @media screen and (max-width: 480px) {
            .sidebar {
                padding: 16px 18px;
            }
            
            .logo {
                font-size: 22px;
            }
            
            .logo span {
                font-size: 11px;
                margin-left: 4px;
            }

            .menu-toggle {
                padding: 8px 12px;
                font-size: 18px;
            }
            
            .menu {
                gap: 6px;
            }
            
            .menu a {
                padding: 10px 14px;
                font-size: 13px;
            }
            
            .content {
                padding: 18px;
            }
            
            .card {
                padding: 20px;
                border-radius: 20px;
            }
            
            h1 {
                font-size: 24px;
            }
        }

        /* TRÈS PETIT MOBILE */
        @media screen and (max-width: 360px) {
            .sidebar {
                padding: 14px 12px;
            }
            
            .logo {
                font-size: 20px;
            }
            
            .logo span {
                display: none;
            }

            .menu-toggle {
                padding: 6px 10px;
                font-size: 16px;
            }
            
            .menu a {
                padding: 8px 10px;
                font-size: 12px;
                flex: 1 0 auto;
            }
            
            .content {
                padding: 14px;
            }
            
            .card {
                padding: 16px;
                border-radius: 18px;
            }
        }

        /* SCROLLBAR PREMIUM */
        .sidebar::-webkit-scrollbar {
            width: 3px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: #0c1425;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: #334153;
            border-radius: 3px;
        }
        
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #42526b;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="sidebar">
        <div class="logo">
            FDK
            <span>Fast Data Keys</span>
        </div>

        <button class="menu-toggle" id="menuToggle" aria-label="Menu">☰</button>

        <div class="menu" id="menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('devis') }}" class="{{ request()->routeIs('devis') ? 'active' : '' }}">Devis</a>
            <a href="{{ route('facture') }}" class="{{ request()->routeIs('facture') ? 'active' : '' }}">Facture</a>
            <a href="{{ route('mailsEnvoye') }}" class="{{ request()->routeIs('mailsEnvoye') ? 'active' : '' }}">Envoi mails</a>
            <a href="{{ route('mailsRecu') }}" class="{{ request()->routeIs('mailsRecu') ? 'active' : '' }}">Mails récus</a>
            <a href="{{ route('configMails') }}" class="{{ request()->routeIs('configMails') ? 'active' : '' }}">Config Mails</a>
        </div>
    </div>

    <div class="content">
        <div class="card">
            @yield('content')
        </div>
    </div>

</div>

<script>
    // Simple JavaScript pour le toggle du menu sur mobile
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.getElementById('menuToggle');
        const menu = document.getElementById('menu');

        if (menuToggle && menu) {
            menuToggle.addEventListener('click', function() {
                menu.classList.toggle('show');
                
                // Changer l'icône du bouton (optionnel)
                if (menu.classList.contains('show')) {
                    menuToggle.textContent = '✕';
                } else {
                    menuToggle.textContent = '☰';
                }
            });

            // Optionnel: Fermer le menu quand on clique sur un lien
            const menuLinks = menu.querySelectorAll('a');
            menuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        menu.classList.remove('show');
                        menuToggle.textContent = '☰';
                    }
                });
            });

            // Optionnel: Gérer le redimensionnement de la fenêtre
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    menu.classList.remove('show');
                    menuToggle.textContent = '☰';
                }
            });
        }
    });
</script>

</body>
</html>