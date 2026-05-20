<?php
$marca_slug = 'cartier';
$marca_nome = 'Cartier';
$marca_slogan = "L'Art de Cartier";
$marca_descricao = 'Cartier combina design francês com precisão suíça. Relógios que são verdadeiras joias.';
$marca_descricao_completa = 'Fundada em 1847, a Cartier é conhecida como "o joalheiro dos reis e o rei dos joalheiros". Os seus relógios são ícones de elegância e sofisticação.';
$marca_logo = 'imagens/cartier-logo.png';
$marca_ano = '1847';
$marca_pais = 'França/Suíça';
$marca_fundador = 'Louis-François Cartier';

$relogios = [
    ['id' => 6, 'nome' => 'Cartier Santos Large', 'preco' => '€ 7.800', 'imagem' => 'imagens/cartier-santos.jpg', 'descricao' => 'Design inspirado na aviação, parafusos visíveis.'],
    ['id' => 7, 'nome' => 'Cartier Tank Française', 'preco' => '€ 4.900', 'imagem' => 'imagens/cartier-tank.jpg', 'descricao' => 'Ícone atemporal inspirado nos tanques da WWI.'],
    ['id' => 8, 'nome' => 'Cartier Ballon Bleu', 'preco' => '€ 6.500', 'imagem' => 'imagens/cartier-ballon.jpg', 'descricao' => 'Design redondo com coroa azul característica.'],
    ['id' => 20, 'nome' => 'Cartier Crash', 'preco' => '€ 89.000', 'imagem' => 'imagens/cartier-crash.jpg', 'descricao' => 'Design surrealista e icónico, uma das peças mais raras da Cartier.'],
    ['id' => 21, 'nome' => 'Panthère de Cartier', 'preco' => '€ 8.200', 'imagem' => 'imagens/cartier-panthere.jpg', 'descricao' => 'Design feminino e elegante com pulseira maleável.'],
    ['id' => 22, 'nome' => 'Pasha de Cartier', 'preco' => '€ 9.500', 'imagem' => 'imagens/cartier-pasha.jpg', 'descricao' => 'Design arrojado com coroa protectora icónica.'],
    ['id' => 23, 'nome' => 'Cartier Baignoire', 'preco' => '€ 7.500', 'imagem' => 'imagens/cartier-baignoire.jpg', 'descricao' => 'Forma oval elegante, inspirado na banheira.'],
    ['id' => 24, 'nome' => 'Cartier Tortue', 'preco' => '€ 12.800', 'imagem' => 'imagens/cartier-tortue.jpg', 'descricao' => 'Caixa em forma de tartaruga, um dos primeiros designs Cartier.'],
    ['id' => 25, 'nome' => 'Cartier Ronde', 'preco' => '€ 5.900', 'imagem' => 'imagens/cartier-ronde.jpg', 'descricao' => 'Elegância clássica redonda com mostrador lunar.'],
    ['id' => 26, 'nome' => 'Cartier Santos-Dumont', 'preco' => '€ 6.200', 'imagem' => 'imagens/cartier-santos-dumont.jpg', 'descricao' => 'Homenagem ao aviador, mais leve e elegante.']
];

include 'header.php';
?>

<section class="brand-banner">
    <div class="brand-banner-overlay"></div>
    <div class="brand-banner-content">
        <div class="brand-logo-large"><img src="<?php echo $marca_logo; ?>" alt="Cartier"></div>
        <h1><?php echo $marca_nome; ?></h1>
        <p class="brand-slogan"><?php echo $marca_slogan; ?></p>
        <div class="brand-years">
            <span><i class="fas fa-calendar-alt"></i> Desde <?php echo $marca_ano; ?></span>
            <span><i class="fas fa-map-marker-alt"></i> <?php echo $marca_pais; ?></span>
        </div>
    </div>
</section>

<section class="brand-description">
    <div class="container">
        <div class="description-grid">
            <div class="description-text">
                <h2>Excelência Cartier</h2>
                <div class="divider"></div>
                <p><?php echo $marca_descricao; ?></p>
                <p><?php echo $marca_descricao_completa; ?></p>
                <div class="brand-founder">
                    <i class="fas fa-quote-left"></i>
                    <p>"O luxo é a simplicidade."</p>
                    <span>- <?php echo $marca_fundador; ?></span>
                </div>
            </div>
            <div class="description-image">
                <img src="imagens/cartier-history.jpg" alt="História Cartier">
                <div class="image-caption"><i class="fas fa-gem"></i> Maison Cartier, Paris</div>
            </div>
        </div>
    </div>
</section>

<section class="collection">
    <div class="container">
        <h2 class="section-title">Coleção Cartier</h2>
        <div class="divider"></div>
        <p class="section-subtitle">Descubra a elegância francesa</p>


        <section class="filter-section">
    <div class="container">
        <div class="filter-container">
            <div class="sort-buttons">
                <button class="btn-sort" id="sort-lowest">
                    <i class="fas fa-arrow-up"></i> Menor Preço
                </button>
                <button class="btn-sort" id="sort-highest">
                    <i class="fas fa-arrow-down"></i> Maior Preço
                </button>
                <button class="btn-reset-sort" id="reset-sort">
                    <i class="fas fa-undo"></i> Reset
                </button>
            </div>
        </div>        
    </div>
</section>
                            <!-- filter section -->



        <div class="watches-grid">
            <?php foreach ($relogios as $relogio): ?>
            <div class="watch-card">
                <div class="watch-image">
                    <img src="<?php echo $relogio['imagem']; ?>" alt="<?php echo $relogio['nome']; ?>">
                    <div class="watch-overlay">
                        <a href="detalhe.php?id=<?php echo $relogio['id']; ?>" class="btn-watch-detail">Ver Detalhes <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="watch-info">
                    <h3><?php echo $relogio['nome']; ?></h3>
                    <p><?php echo $relogio['descricao']; ?></p>
                    <div class="watch-price"><?php echo $relogio['preco']; ?></div>
                    <div class="watch-actions">
                        <a href="detalhe.php?id=<?php echo $relogio['id']; ?>" class="btn-detail"><i class="fas fa-info-circle"></i> Detalhes</a>
                        <a href="contacto.php?watch=<?php echo urlencode($relogio['nome']); ?>" class="btn-consult"><i class="fas fa-calendar-check"></i> Consulta</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="brand-features">
    <div class="container">
        <h2 class="section-title">O Legado Cartier</h2>
        <div class="divider"></div>
        <div class="features-grid">
            <div class="feature-item"><i class="fas fa-crown"></i><h3>Joalheiro dos Reis</h3><p>Design exclusivo para realeza e celebridades.</p></div>
            <div class="feature-item"><i class="fas fa-drawing"></i><h3>Design Icónico</h3><p>Santos, Tank e Ballon Bleu - linhas intemporais.</p></div>
            <div class="feature-item"><i class="fas fa-gem"></i><h3>Pedras Preciosas</h3><p>Seleção das mais finas gemas do mundo.</p></div>
            <div class="feature-item"><i class="fas fa-clock"></i><h3>Movimentos Suíços</h3><p>Precisão e elegância combinadas.</p></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container"><div class="cta-content"><h2>Encontre o Cartier Perfeito</h2><p>Agende uma consulta personalizada na nossa boutique</p><a href="contacto.php" class="btn-cta">Marcar Consulta <i class="fas fa-arrow-right"></i></a></div></div>
</section>

<?php include 'footer.php'; ?>