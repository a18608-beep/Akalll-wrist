<?php
// Incluir os dados dos relógios
include 'data/relogios.php';

// Array com os IDs dos relógios em destaque
$destaques_ids = [2, 7, 11]; // Daytona, Tank Française, RM 35-01

// Função para buscar relógio por ID
function getRelogioDestaque($id, $todas_marcas) {
    foreach ($todas_marcas as $marca_slug => $marca) {
        foreach ($marca['relogios'] as $relogio) {
            if ($relogio['id'] == $id) {
                $relogio['marca_slug'] = $marca_slug;
                return $relogio;
            }
        }
    }
    return null;
}

// Buscar os relógios em destaque
$destaques = [];
foreach ($destaques_ids as $id) {
    $relogio = getRelogioDestaque($id, $todas_marcas);
    if ($relogio) {
        $destaques[] = $relogio;
    }
}

include 'header.php';
?>

<!-- Hero Section - Full Screen -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title">
            <span class="title-small">A Arte do Tempo</span>
            <span class="title-large">Akalll Wrists</span>
        </h1>
        <p class="hero-subtitle">Descubra a coleção mais exclusiva de relógios de luxo do mundo</p>
        <a href="#marcas" class="btn-hero">Explorar Coleção <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="hero-scroll">
        <span>Scroll</span>
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<!-- Secção Sobre -->
<section class="about">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h2 class="section-title">Excelência em Relojoaria</h2>
                <div class="divider"></div>
                <p>Há mais de duas décadas que a Luxo Timepieces representa o pináculo da relojoaria de luxo. Selecionamos cuidadosamente cada peça das mais prestigiadas marcas mundiais, oferecendo uma experiência única a colecionadores e entusiastas.</p>
                <p>Mais do que relógios, oferecemos legados que atravessam gerações. Cada movimento, cada detalhe, cada material é escolhido com a máxima exigência.</p>
                <div class="about-stats">
                    <div class="stat">
                        <span class="stat-number">20+</span>
                        <span class="stat-label">Anos de Excelência</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">15+</span>
                        <span class="stat-label">Marcas Exclusivas</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">5000+</span>
                        <span class="stat-label">Clientes Satisfeitos</span>
                    </div>
                </div>
            </div>
            <div class="about-image">
                <img src="imagens/about-watch.jpg" alt="Relógio de luxo">
            </div>
        </div>
    </div>
</section>

<!-- Secção Marcas -->
<section class="brands" id="marcas">
    <div class="container">
        <h2 class="section-title">Marcas Prestigiadas</h2>
        <div class="divider"></div>
        <p class="section-subtitle">As mais icónicas casas de relojoaria mundial</p>
        
        <div class="brands-grid">
            <!-- Rolex -->
            <div class="brand-card">
                <div class="brand-image">
                    <img src="imagens/rolex-logo.png" alt="Rolex">
                </div>
                <div class="brand-overlay">
                    <h3>Rolex</h3>
                    <p>A Crown for Every Achievement</p>
                    <a href="rolex.php" class="btn-brand">Descobrir <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- Cartier -->
            <div class="brand-card">
                <div class="brand-image">
                    <img src="imagens/cartier-logo.png" alt="Cartier">
                </div>
                <div class="brand-overlay">
                    <h3>Cartier</h3>
                    <p>L'Art de Cartier</p>
                    <a href="cartier.php" class="btn-brand">Descobrir <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- Audemars Piguet -->
            <div class="brand-card">
                <div class="brand-image">
                    <img src="imagens/audemarspiguet-logo.png" alt="Audemars Piguet">
                </div>
                <div class="brand-overlay">
                    <h3>Audemars Piguet</h3>
                    <p>Seek Beyond</p>
                    <a href="audemarspiguet.php" class="btn-brand">Descobrir <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- Richard Mille -->
            <div class="brand-card">
                <div class="brand-image">
                    <img src="imagens/richardmille-logo.png" alt="Richard Mille">
                </div>
                <div class="brand-overlay">
                    <h3>Richard Mille</h3>
                    <p>Inovação Extrema</p>
                    <a href="richardmille.php" class="btn-brand">Descobrir <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- Jacob & Co. -->
            <div class="brand-card">
                <div class="brand-image">
                    <img src="imagens/jacobco-logo.png" alt="Jacob & Co.">
                </div>
                <div class="brand-overlay">
                    <h3>Jacob & Co.</h3>
                    <p>Arte e Inovação</p>
                    <a href="jacobco.php" class="btn-brand">Descobrir <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Secção Destaque - AGORA VEM DOS DADOS -->
<section class="featured">
    <div class="container">
        <h2 class="section-title">Peças em Destaque</h2>
        <div class="divider"></div>
        <p class="section-subtitle">Os nossos relógios mais procurados</p>
        
        <div class="featured-grid">
            <?php foreach ($destaques as $relogio): ?>
            <div class="featured-card">
                <div class="featured-img">
                    <img src="<?php echo $relogio['imagem']; ?>" alt="<?php echo $relogio['nome']; ?>">
                </div>
                <div class="featured-info">
                    <h3><?php echo $relogio['nome']; ?></h3>
                    <p><?php echo $relogio['descricao_curta']; ?></p>
                    <span class="featured-price"><?php echo $relogio['preco_euro']; ?></span>
                    <a href="detalhe.php?id=<?php echo $relogio['id']; ?>" class="btn-detail">Ver Detalhes</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Secção Newsletter -->
<section class="newsletter">
    <div class="container">
        <div class="newsletter-content">
            <h2>Newsletter Exclusiva</h2>
            <p>Receba as últimas novidades e coleções exclusivas</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="O seu email" required>
                <button type="submit">Subscrever <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
</section>

<?php
// Incluir o footer
include 'footer.php';
?>
