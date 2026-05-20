<?php
$marca_slug = 'richardmille';
$marca_nome = 'Richard Mille';
$marca_slogan = 'Inovação Extrema';
$marca_descricao = 'Relógios de alta tecnologia com materiais de ponta e designs revolucionários.';
$marca_descricao_completa = 'Richard Mille redefiniu a relojoaria com relógios que parecem vindos do futuro, usando materiais como carbono forjado, titânio e cerâmica. Cada peça é uma obra-prima da engenharia moderna, combinando tecnologia de Fórmula 1 com a mais alta relojoaria suíça.';
$marca_logo = 'imagens/richardmille-logo.png';
$marca_ano = '2001';
$marca_pais = 'Suíça';
$marca_fundador = 'Richard Mille';

$relogios = [
    // RELÓGIOS ORIGINAIS
    ['id' => 11, 'nome' => 'Richard Mille RM 35-01', 'preco' => '€ 185.000', 'imagem' => 'imagens/richardmille-01.jpg', 'descricao' => 'Design em carbono forjado, ultraleve e resistente. Conhecido como "Rafael Nadal".'],
    ['id' => 12, 'nome' => 'Richard Mille RM 67-01', 'preco' => '€ 165.000', 'imagem' => 'imagens/richardmille-02.jpg', 'descricao' => 'O relógio automático mais fino da marca, com apenas 7.8mm de espessura.'],
    ['id' => 35, 'nome' => 'Richard Mille RM 11-03', 'preco' => '€ 245.000', 'imagem' => 'imagens/richardmille-11-03.jpg', 'descricao' => 'Cronógrafo automático com calendário anual e contador de 12 horas.'],
    ['id' => 36, 'nome' => 'Richard Mille RM 27-03', 'preco' => '€ 725.000', 'imagem' => 'imagens/richardmille-27-03.jpg', 'descricao' => 'Tourbillon criado para Rafael Nadal, suporta impactos de até 10.000 G.'],
    ['id' => 37, 'nome' => 'Richard Mille RM 055', 'preco' => '€ 195.000', 'imagem' => 'imagens/richardmille-055.jpg', 'descricao' => 'Bubba Watson, design desportivo icónico com mostrador esqueletizado.'],
    ['id' => 38, 'nome' => 'Richard Mille RM 50-03', 'preco' => '€ 1.850.000', 'imagem' => 'imagens/richardmille-50-03.jpg', 'descricao' => 'Tourbillon split-seconds, o mais leve do mundo. Edição McLaren.'],
    ['id' => 39, 'nome' => 'Richard Mille RM 030', 'preco' => '€ 175.000', 'imagem' => 'imagens/richardmille-030.jpg', 'descricao' => 'Reserva de marcha declutchable rotor, inovação em carbono TPT.'],
    ['id' => 40, 'nome' => 'Richard Mille RM 052', 'preco' => '€ 495.000', 'imagem' => 'imagens/richardmille-052.jpg', 'descricao' => 'Tourbillon esqueleto crânio humano, design único e artístico.'],
    ['id' => 41, 'nome' => 'Richard Mille RM 72-01', 'preco' => '€ 265.000', 'imagem' => 'imagens/richardmille-72-01.jpg', 'descricao' => 'Cronógrafo automático com design lifestyle para uso diário.'],
    ['id' => 42, 'nome' => 'Richard Mille RM 74-01', 'preco' => '€ 285.000', 'imagem' => 'imagens/richardmille-74-01.jpg', 'descricao' => 'Design elegante com movimento automático e micro-rotor em ouro.']
];

include 'header.php';
?>

<section class="brand-banner">
    <div class="brand-banner-overlay"></div>
    <div class="brand-banner-content">
        <div class="brand-logo-large"><img src="<?php echo $marca_logo; ?>" alt="Richard Mille"></div>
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
                <h2>Excelência RM</h2>
                <div class="divider"></div>
                <p><?php echo $marca_descricao; ?></p>
                <p><?php echo $marca_descricao_completa; ?></p>
                <div class="brand-founder">
                    <i class="fas fa-quote-left"></i>
                    <p>"Fazer o que nunca foi feito. Ultrapassar os limites da relojoaria."</p>
                    <span>- Richard Mille</span>
                </div>
            </div>
            <div class="description-image">
                <img src="imagens/richardmille-history.jpg" alt="História Richard Mille">
                <div class="image-caption"><i class="fas fa-microchip"></i> Manufactura RM, Les Breuleux</div>
            </div>
        </div>
    </div>
</section>

<section class="collection">
    <div class="container">
        <h2 class="section-title">Coleção Richard Mille</h2>
        <div class="divider"></div>
        <p class="section-subtitle">Descubra o futuro da relojoaria</p>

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
        <h2 class="section-title">Tecnologia RM</h2>
        <div class="divider"></div>
        <div class="features-grid">
            <div class="feature-item"><i class="fas fa-weight-hanging"></i><h3>Ultra-leve</h3><p>Relógios com menos de 30 gramas, revolucionários.</p></div>
            <div class="feature-item"><i class="fas fa-carbon-copy"></i><h3>Carbono Forjado</h3><p>Material resistente e exclusivo da Fórmula 1.</p></div>
            <div class="feature-item"><i class="fas fa-shield-virus"></i><h3>Alta Resistência</h3><p>Suporta impactos de até 10.000 G.</p></div>
            <div class="feature-item"><i class="fas fa-charging-station"></i><h3>Tourbillon</h3><p>Complicações de alta relojoaria.</p></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Encontre o Richard Mille Perfeito</h2>
            <p>Agende uma consulta personalizada na nossa boutique</p>
            <a href="contacto.php" class="btn-cta">Marcar Consulta <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>