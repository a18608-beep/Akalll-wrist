<?php
$marca_slug = 'rolex';
$marca_nome = 'Rolex';
$marca_slogan = 'A Crown for Every Achievement';
$marca_descricao = 'Desde 1905, a Rolex tem sido sinónimo de prestígio, precisão e inovação.';
$marca_descricao_completa = 'A história da Rolex é marcada por inovações que mudaram a relojoaria. Foram os primeiros a criar um relógio de pulso à prova de água com a Oyster em 1926, e introduziram o movimento automático Perpetual em 1931.';
$marca_logo = 'imagens/rolex-logo.png';
$marca_ano = '1905';
$marca_pais = 'Suíça';
$marca_fundador = 'Hans Wilsdorf';

$relogios = [
    ['id' => 1, 'nome' => 'Rolex Submariner Date', 'preco' => '€ 12.500', 'imagem' => 'imagens/rolex-submariner.jpg', 'descricao' => 'O icónico relógio de mergulho com luneta em cerâmica preta.'],
    ['id' => 2, 'nome' => 'Rolex Cosmograph Daytona', 'preco' => '€ 32.900', 'imagem' => 'imagens/rolex-daytona.jpg', 'descricao' => 'O cronógrafo lendário imortalizado por Paul Newman.'],
    ['id' => 3, 'nome' => 'Rolex Datejust 36', 'preco' => '€ 9.200', 'imagem' => 'imagens/rolex-datejust.jpg', 'descricao' => 'Elegância clássica com data automática.'],
    ['id' => 4, 'nome' => 'Rolex GMT-Master II', 'preco' => '€ 14.800', 'imagem' => 'imagens/rolex-gmt.jpg', 'descricao' => 'Duplo fuso horário com luneta bicolor icónica.'],
    ['id' => 5, 'nome' => 'Rolex Explorer', 'preco' => '€ 7.800', 'imagem' => 'imagens/rolex-explorer.jpg', 'descricao' => 'Acompanhou a primeira escalada ao Evereste.'],
    ['id' => 15, 'nome' => 'Rolex Yacht-Master 42', 'preco' => '€ 27.500', 'imagem' => 'imagens/rolex-yachtmaster.jpg', 'descricao' => 'Elegância náutica com luneta em platina, perfeito para navegadores.'],
    ['id' => 16, 'nome' => 'Rolex Sea-Dweller 43', 'preco' => '€ 16.900', 'imagem' => 'imagens/rolex-seadweller.jpg', 'descricao' => 'O relógio de mergulho profissional com resistência até 1220 metros.'],
    ['id' => 17, 'nome' => 'Rolex Oyster Perpetual 41', 'preco' => '€ 6.500', 'imagem' => 'imagens/rolex-oysterperpetual.jpg', 'descricao' => 'A essência da Rolex, design clean com movimento Perpetual.'],
    ['id' => 18, 'nome' => 'Rolex Sky-Dweller', 'preco' => '€ 44.500', 'imagem' => 'imagens/rolex-skydweller.jpg', 'descricao' => 'Anual calendar e duplo fuso horário via anel anual.'],
    ['id' => 19, 'nome' => 'Rolex Day-Date 40', 'preco' => '€ 41.200', 'imagem' => 'imagens/rolex-daydate.jpg', 'descricao' => 'O relógio dos presidentes, com dia e data em português.']
    ];

include 'header.php';
?>

<section class="brand-banner">
    <div class="brand-banner-overlay"></div>
    <div class="brand-banner-content">
        <div class="brand-logo-large"><img src="<?php echo $marca_logo; ?>" alt="Rolex"></div>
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
                <h2>Excelência Rolex</h2>
                <div class="divider"></div>
                <p><?php echo $marca_descricao; ?></p>
                <p><?php echo $marca_descricao_completa; ?></p>
                <div class="brand-founder">
                    <i class="fas fa-quote-left"></i>
                    <p>"A excelência não é um ato, mas um hábito."</p>
                    <span>- <?php echo $marca_fundador; ?></span>
                </div>
            </div>
            <div class="description-image">
                <img src="imagens/rolex-history.jpg" alt="História Rolex">
                <div class="image-caption"><i class="fas fa-industry"></i> Manufactura Rolex, Genebra</div>
            </div>
        </div>
    </div>


</section>





<section class="collection">
    <div class="container">
        <h2 class="section-title">Coleção Rolex</h2>
        <div class="divider"></div>
        <p class="section-subtitle">Descubra a excelência em cada detalhe</p>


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
        <h2 class="section-title">A Excelência Rolex</h2>
        <div class="divider"></div>
        <div class="features-grid">
            <div class="feature-item"><i class="fas fa-gem"></i><h3>Materiais Nobres</h3><p>Aço Oystersteel 904L, ouro 18k, platina e cerâmica.</p></div>
            <div class="feature-item"><i class="fas fa-certificate"></i><h3>Certificação Superlative</h3><p>Precisão de -2/+2 segundos por dia.</p></div>
            <div class="feature-item"><i class="fas fa-tachometer-alt"></i><h3>Reserva de Marcha</h3><p>Até 70 horas de autonomia.</p></div>
            <div class="feature-item"><i class="fas fa-water"></i><h3>Impermeabilidade</h3><p>Sistema Triplock com proteção total.</p></div>
        </div>
    </div>
</section>


<section class="cta-section">
    <div class="container"><div class="cta-content"><h2>Encontre o Rolex Perfeito</h2><p>Agende uma consulta personalizada na nossa boutique</p><a href="contacto.php" class="btn-cta">Marcar Consulta <i class="fas fa-arrow-right"></i></a></div></div>
</section>

<?php include 'footer.php'; ?>