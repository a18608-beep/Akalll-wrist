<?php
$marca_slug = 'jacobco';
$marca_nome = 'Jacob & Co.';
$marca_slogan = 'Arte e Inovação';
$marca_descricao = 'Relógios extravagantes com pedras preciosas e complicações astronómicas.';
$marca_descricao_completa = 'Jacob & Co. é conhecida pelos seus designs ousados e relógios que parecem verdadeiras obras de arte. Cada peça é uma celebração da criatividade e da mais alta joalheria. Fundada em 1986 por Jacob Arabo, a marca tornou-se sinónimo de luxo extremo e inovação relojoeira.';
$marca_logo = 'imagens/jacobco-logo.png';
$marca_ano = '1986';
$marca_pais = 'EUA/Suíça';
$marca_fundador = 'Jacob Arabo';

$relogios = [
    // RELÓGIOS ORIGINAIS
    ['id' => 13, 'nome' => 'Jacob & Co. Astronomia', 'preco' => '€ 580.000', 'imagem' => 'imagens/jacobco-astronomia.jpg', 'descricao' => 'Tourbillon celestial com esfera rotativa. Planetário em miniatura no pulso.'],
    ['id' => 14, 'nome' => 'Jacob & Co. Epic X', 'preco' => '€ 45.000', 'imagem' => 'imagens/jacobco-epic.jpg', 'descricao' => 'Design desportivo com estrutura esqueletizada e coroa às 6 horas.'],
    ['id' => 43, 'nome' => 'Jacob & Co. Billionaire', 'preco' => '€ 18.000.000', 'imagem' => 'imagens/jacobco-billionaire.jpg', 'descricao' => 'O relógio mais caro do mundo com 260 diamantes em corte esmeralda.'],
    ['id' => 44, 'nome' => 'Jacob & Co. Twin Turbo Furious', 'preco' => '€ 580.000', 'imagem' => 'imagens/jacobco-twin-turbo.jpg', 'descricao' => 'Duplo tourbillon com cronógrafo vertical, inspirado em carros de corrida.'],
    ['id' => 45, 'nome' => 'Jacob & Co. Bugatti Chiron Tourbillon', 'preco' => '€ 980.000', 'imagem' => 'imagens/jacobco-bugatti.jpg', 'descricao' => 'Homenagem ao Bugatti Chiron com motor W16 em miniatura funcional.'],
    ['id' => 46, 'nome' => 'Jacob & Co. Casino Tourbillon', 'preco' => '€ 380.000', 'imagem' => 'imagens/jacobco-casino.jpg', 'descricao' => 'Roleta funcional e dados giratórios no mostrador.'],
    ['id' => 47, 'nome' => 'Jacob & Co. Five Time Zone', 'preco' => '€ 65.000', 'imagem' => 'imagens/jacobco-five-timezone.jpg', 'descricao' => 'Cinco fusos horários para viajantes globais.'],
    ['id' => 48, 'nome' => 'Jacob & Co. Epic SF24', 'preco' => '€ 180.000', 'imagem' => 'imagens/jacobco-epic-sf24.jpg', 'descricao' => 'Janelas tipo aeroporto para fusos horários inovadores.'],
    ['id' => 49, 'nome' => 'Jacob & Co. Quenttin', 'preco' => '€ 320.000', 'imagem' => 'imagens/jacobco-quenttin.jpg', 'descricao' => 'Reserva de marcha impressionante de 31 dias com 5 barris.'],
    ['id' => 50, 'nome' => 'Jacob & Co. Caviar Tourbillon', 'preco' => '€ 295.000', 'imagem' => 'imagens/jacobco-caviar.jpg', 'descricao' => 'Ouro preto e diamantes caviar com tourbillon visível.']
];

include 'header.php';
?>

<section class="brand-banner">
    <div class="brand-banner-overlay"></div>
    <div class="brand-banner-content">
        <div class="brand-logo-large"><img src="<?php echo $marca_logo; ?>" alt="Jacob & Co."></div>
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
                <h2>Excelência Jacob & Co.</h2>
                <div class="divider"></div>
                <p><?php echo $marca_descricao; ?></p>
                <p><?php echo $marca_descricao_completa; ?></p>
                <div class="brand-founder">
                    <i class="fas fa-quote-left"></i>
                    <p>"Inspirar o impossível. Criar o que nunca foi visto antes."</p>
                    <span>- Jacob Arabo</span>
                </div>
            </div>
            <div class="description-image">
                <img src="imagens/jacobco-history.jpg" alt="História Jacob & Co.">
                <div class="image-caption"><i class="fas fa-gem"></i> Atelier Jacob & Co., Nova Iorque</div>
            </div>
        </div>
    </div>
</section>

<section class="collection">
    <div class="container">
        <h2 class="section-title">Coleção Jacob & Co.</h2>
        <div class="divider"></div>
        <p class="section-subtitle">Descubra o extraordinário</p>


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
        <h2 class="section-title">O Mundo Jacob & Co.</h2>
        <div class="divider"></div>
        <div class="features-grid">
            <div class="feature-item"><i class="fas fa-globe-americas"></i><h3>Astronomia</h3><p>Planetário em miniatura no pulso com Terra e Lua.</p></div>
            <div class="feature-item"><i class="fas fa-gem"></i><h3>Pedras Preciosas</h3><p>Diamantes e safiras selecionadas à mão.</p></div>
            <div class="feature-item"><i class="fas fa-rocket"></i><h3>Design Ousado</h3><p>Relógios que desafiam todas as convenções.</p></div>
            <div class="feature-item"><i class="fas fa-crown"></i><h3>Edições Limitadas</h3><p>Peças exclusivas para colecionadores exigentes.</p></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Encontre o Jacob & Co. Perfeito</h2>
            <p>Agende uma consulta personalizada na nossa boutique</p>
            <a href="contacto.php" class="btn-cta">Marcar Consulta <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>