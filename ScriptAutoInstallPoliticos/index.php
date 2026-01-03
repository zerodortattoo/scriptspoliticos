<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$pdo = Database::getConnection();

// Carregar Configurações
$stmt = $pdo->query("SELECT * FROM config LIMIT 1");
$config = $stmt->fetch() ?: ['titulo_site' => 'Meu Candidato', 'whatsapp' => '', 'pix_key' => ''];

// Carregar Candidato
$stmt = $pdo->query("SELECT * FROM candidato LIMIT 1");
$candidato = $stmt->fetch() ?: [
    'nome' => 'Candidato', 
    'numero' => '00000', 
    'partido' => 'PARTIDO', 
    'biografia' => 'Biografia não cadastrada.', 
    'foto' => 'assets/img/default.jpg'
];

// Carregar Notícias
$stmt = $pdo->query("SELECT * FROM noticias ORDER BY id DESC LIMIT 3");
$noticias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($config['titulo_site']); ?> | O Futuro é Agora</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome para Ícones -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;700;900&family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #003366; 
            --accent-color: <?php echo htmlspecialchars($config['cor_tema']); ?>;
            --secondary-color: #E63946; 
            --text-dark: #1a1a1a;
            --text-light: #f8f9fa;
            --hero-overlay: linear-gradient(135deg, rgba(0, 51, 102, 0.9) 0%, rgba(0, 0, 0, 0.6) 100%);
        }

        body { font-family: 'Montserrat', sans-serif; color: var(--text-dark); overflow-x: hidden; }
        h1, h2, h3, h4 { font-family: 'Merriweather', serif; font-weight: 700; }
        
        .navbar { transition: all 0.4s ease; padding: 1.5rem 0; background: transparent; }
        .navbar.scrolled { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 0.8rem 0; }
        .navbar-brand { font-weight: 900; font-size: 1.5rem; color: #fff; letter-spacing: -1px; }
        .navbar.scrolled .navbar-brand, .navbar.scrolled .nav-link { color: var(--primary-color); }
        .nav-link { color: rgba(255,255,255,0.9); font-weight: 600; margin-right: 15px; position: relative; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: 0; left: 0; background-color: var(--accent-color); transition: width 0.3s; }
        .nav-link:hover::after { width: 100%; }
        
        .btn-donate { background-color: var(--secondary-color); color: white; font-weight: 800; border-radius: 50px; padding: 10px 30px; box-shadow: 0 4px 15px rgba(230, 57, 70, 0.4); transition: transform 0.3s; border: none; }
        .btn-donate:hover { transform: scale(1.05); background-color: #c92a36; color: white; }

        .hero-section { height: 100vh; min-height: 600px; background: var(--hero-overlay), url('https://images.unsplash.com/photo-1541872703-74c5963631df?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center top; background-attachment: fixed; display: flex; align-items: center; position: relative; }
        .hero-content h1 { font-size: 4.5rem; color: white; line-height: 1.1; margin-bottom: 20px; }
        .hero-content p { font-size: 1.4rem; color: rgba(255,255,255,0.9); margin-bottom: 30px; font-weight: 300; }
        .hero-badge { background-color: var(--accent-color); color: var(--primary-color); padding: 5px 15px; text-transform: uppercase; font-weight: 800; letter-spacing: 2px; font-size: 0.8rem; display: inline-block; margin-bottom: 20px; }

        .about-section { padding: 100px 0; position: relative; }
        .about-img { border-radius: 10px; box-shadow: 20px 20px 0px var(--primary-color); width: 100%; height: auto; }
        .quote-box { border-left: 4px solid var(--accent-color); padding-left: 20px; margin: 30px 0; font-style: italic; color: #555; font-size: 1.1rem; }

        .news-section { background-color: #f4f6f9; padding: 100px 0; }
        .section-title { text-align: center; margin-bottom: 60px; }
        .section-title h2 { font-size: 3rem; color: var(--primary-color); }
        .section-title span { display: block; width: 60px; height: 4px; background: var(--accent-color); margin: 15px auto 0; }
        .news-card { border: none; border-radius: 12px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; height: 100%; background: white; }
        .news-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .news-img { height: 220px; object-fit: cover; width: 100%; }
        .news-body { padding: 25px; }
        .news-date { font-size: 0.8rem; color: #888; font-weight: 600; margin-bottom: 10px; display: block; }
        .news-title { font-size: 1.3rem; font-weight: 700; margin-bottom: 15px; line-height: 1.4; }
        .news-link { color: var(--secondary-color); font-weight: 700; text-decoration: none; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }

        @media (max-width: 768px) {
            .hero-content h1 { font-size: 3rem; }
            .about-img { box-shadow: 10px 10px 0px var(--primary-color); margin-bottom: 40px; }
            .hero-section { background-position: center; }
            .navbar-collapse { background: white; padding: 20px; border-radius: 10px; margin-top: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
            .nav-link { color: var(--text-dark) !important; }
        }
    </style>
    <?php echo $config['scripts_head']; ?>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-flag me-2"></i><?php echo htmlspecialchars($candidato['nome']); ?> <span style="color:var(--accent-color)"><?php echo htmlspecialchars($candidato['numero']); ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#home">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Quem Sou</a></li>
                    <li class="nav-item"><a class="nav-link" href="#news">Notícias</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="#donate" class="btn btn-donate">
                            FAÇA PARTE <i class="fas fa-heart ms-1"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Banner -->
    <header id="home" class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <span class="hero-badge">Eleições 2026</span>
                        <h1><?php echo htmlspecialchars($config['titulo_site']); ?></h1>
                        <p>Coragem para fazer diferente. Experiência para fazer dar certo.</p>
                        
                        <div class="d-flex gap-3">
                            <a href="#about" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-bold">Conheça a História</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Seção Quem Sou -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="about-img-wrapper">
                        <?php if ($candidato['foto']): ?>
                        <img src="<?php echo htmlspecialchars($candidato['foto']); ?>" alt="<?php echo htmlspecialchars($candidato['nome']); ?>" class="img-fluid about-img">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h4 class="text-uppercase text-primary fw-bold mb-3"><?php echo htmlspecialchars($candidato['partido']); ?> - <?php echo htmlspecialchars($candidato['numero']); ?></h4>
                    <h2 class="mb-4">Uma vida dedicada a servir nossa comunidade.</h2>
                    
                    <p class="text-muted">
                        <?php echo nl2br(htmlspecialchars($candidato['biografia'])); ?>
                    </p>
                    
                    <div class="quote-box">
                        "A política não é sobre poder, é sobre pessoas. É sobre garantir que cada família tenha dignidade e esperança."
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção de Notícias -->
    <section id="news" class="news-section">
        <div class="container">
            <div class="section-title">
                <h2>Últimas Notícias</h2>
                <span></span>
                <p class="text-muted mt-3">Acompanhe nosso trabalho em tempo real.</p>
            </div>

            <div class="row g-4">
                <?php if (count($noticias) > 0): ?>
                    <?php foreach($noticias as $post): ?>
                    <div class="col-md-4">
                        <div class="news-card">
                            <img src="<?php echo htmlspecialchars($post['imagem']); ?>" class="news-img" alt="<?php echo htmlspecialchars($post['titulo']); ?>">
                            <div class="news-body">
                                <span class="news-date"><i class="far fa-calendar-alt me-2"></i>Recente</span>
                                <h3 class="news-title"><?php echo htmlspecialchars($post['titulo']); ?></h3>
                                <p class="text-muted small"><?php echo substr(htmlspecialchars($post['texto']), 0, 100) . '...'; ?></p>
                                <a href="#" class="news-link">Ler Mais <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center">Nenhuma notícia cadastrada.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5" id="donate">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h4 class="fw-bold mb-3"><?php echo htmlspecialchars($candidato['nome']); ?></h4>
                    <p class="text-white-50">Transparência, ética e trabalho duro. Juntos vamos construir uma cidade para todos.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Contato</h5>
                    <ul class="list-unstyled text-white-50">
                        <li><i class="fab fa-whatsapp me-2"></i> <?php echo htmlspecialchars($config['whatsapp']); ?></li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> Comitê Central</li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Apoie com PIX</h5>
                    <p class="text-white-50">Chave: <?php echo htmlspecialchars($config['pix_key']); ?></p>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center text-white-50 small">
                &copy; 2026 Campanha Oficial.
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Simples para Navbar -->
    <script>
        const navbar = document.getElementById('mainNavbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                navbar.classList.add('navbar-light');
                navbar.classList.remove('navbar-dark');
            } else {
                navbar.classList.remove('scrolled');
                navbar.classList.remove('navbar-light');
                navbar.classList.add('navbar-dark');
            }
        });
        if (window.scrollY > 50) navbar.classList.add('scrolled');
    </script>
</body>
</html>