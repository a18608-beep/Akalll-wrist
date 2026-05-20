<?php
$marca_slug = 'audemarspiguet';
$marca_nome = 'Audemars Piguet';
$marca_slogan = 'Seek Beyond';
$marca_descricao = 'Inovação e tradição desde 1875. O Royal Oak revolucionou a indústria.';
$marca_descricao_completa = 'Fundada no Vale de Joux, a Audemars Piguet é conhecida pelos seus designs arrojados e complicações extraordinárias. É uma das mais prestigiadas manufactures relojoeiras suíças, mantendo-se independente e familiar desde 1875.';
$marca_logo = 'imagens/audemarspiguet-logo.png';
$marca_ano = '1875';
$marca_pais = 'Suíça';
$marca_fundador = 'Jules Louis Audemars & Edward Auguste Piguet';

$relogios = [
    // RELÓGIOS ORIGINAIS
    ['id' => 9, 'nome' => 'Audemars Piguet Royal Oak', 'preco' => '€ 28.900', 'imagem' => 'imagens/ap-royaloak.jpg', 'descricao' => 'O icónico relógio octogonal que revolucionou a indústria.'],
    ['id' => 10, 'nome' => 'Audemars Piguet Royal Oak Offshore', 'preco' => '€ 35.500', 'imagem' => 'imagens/ap-offshore.jpg', 'descricao' => 'Versão robusta e desportiva do Royal Oak.'],
    ['id' => 27, 'nome' => 'Audemars Piguet Code 11.59 Starwheel', 'preco' => '€ 52.000', 'imagem' => 'imagens/ap-codestarwheel.jpg', 'descricao' => 'Horas flutuantes com discos rotativos inovadores.'],
    ['id' => 28, 'nome' => 'Audemars Piguet Code 11.59 Flying Tourbillon', 'preco' => '€ 158.000', 'imagem' => 'imagens/ap-codeflyingtourbillon.jpg', 'descricao' => 'Tourbillon volante com design esqueletizado.'],
    ['id' => 29, 'nome' => 'Audemars Piguet Code 11.59 Minute Repeater Supersonnerie', 'preco' => '€ 385.000', 'imagem' => 'imagens/ap-codeminuterepeater.jpg', 'descricao' => 'Repetição de minutos com tecnologia Supersonnerie.'],
    ['id' => 30, 'nome' => 'Audemars Piguet Millenary', 'preco' => '€ 45.000', 'imagem' => 'imagens/ap-millenary.jpg', 'descricao' => 'Caixa oval com movimento excêntrico.'],
    ['id' => 31, 'nome' => 'Audemars Piguet Millenary Pianoforte', 'preco' => '€ 62.000', 'imagem' => 'imagens/ap-millenarypianoforte.jpg', 'descricao' => 'Homenagem ao piano, inspirado no teclado.'],
    ['id' => 32, 'nome' => 'Audemars Piguet Jules Audemars', 'preco' => '€ 38.000', 'imagem' => 'imagens/ap-julesaudemars.jpg', 'descricao' => 'Elegância clássica em nome do fundador.'],
    ['id' => 33, 'nome' => 'Audemars Piguet Star Wheel', 'preco' => '€ 48.000', 'imagem' => 'imagens/ap-starwheel.jpg', 'descricao' => 'Complicação icónica das horas flutuantes.'],
    ['id' => 34, 'nome' => 'Audemars Piguet Tradition d\'Excellence', 'preco' => '€ 175.000', 'imagem' => 'imagens/ap-traditionexcellence.jpg', 'descricao' => 'Tourbillon e segundos mortos, o auge da tradição.']
];

include 'header.php';
?>

<section class="brand-banner">
    <div class="brand-banner-overlay"></div>
    <div class="brand-banner-content">
        <div class="brand-logo-large"><img src="<?php echo $marca_logo; ?>" alt="Audemars Piguet"></div>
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
                <h2>Excelência AP</h2>
                <div class="divider"></div>
                <p><?php echo $marca_descricao; ?></p>
                <p><?php echo $marca_descricao_completa; ?></p>
                <div class="brand-founder">
                    <i class="fas fa-quote-left"></i>
                    <p>"Para ser excelente, é preciso ousar. Para ousar, é preciso ser independente."</p>
                    <span>- Jules Louis Audemars</span>
                </div>
            </div>
            <div class="description-image">
                <img src="imagens/ap-history.jpg" alt="História Audemars Piguet">
                <div class="image-caption"><i class="fas fa-industry"></i> Manufactura AP, Le Brassus</div>
            </div>
        </div>
    </div>
</section>

<section class="collection">
    <div class="container">
        <h2 class="section-title">Coleção Audemars Piguet</h2>
        <div class="divider"></div>
        <p class="section-subtitle">Descubra a inovação e tradição</p>

        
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
        <h2 class="section-title">O Legado AP</h2>
        <div class="divider"></div>
        <div class="features-grid">
            <div class="feature-item"><i class="fas fa-gripfire"></i><h3>Mostrador Tapisserie</h3><p>Padrão único em máquinas do século XIX, um ícone do Royal Oak.</p></div>
            <div class="feature-item"><i class="fas fa-shield-alt"></i><h3>Design Octogonal</h3><p>Luneta com 8 parafusos visíveis em ouro branco - um marco do design.</p></div>
            <div class="feature-item"><i class="fas fa-microchip"></i><h3>Materiais Inovadores</h3><p>Forjado carbono, cerâmica negra, titânio e ouro cromado.</p></div>
            <div class="feature-item"><i class="fas fa-clock"></i><h3>Complicações</h3><p>Tourbillon, cronógrafo flyback, repetição minutos e perpetual calendar.</p></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Encontre o Audemars Piguet Perfeito</h2>
            <p>Agende uma consulta personalizada na nossa boutique</p>
            <a href="contacto.php" class="btn-cta">Marcar Consulta <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>