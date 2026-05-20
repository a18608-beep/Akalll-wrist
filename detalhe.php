<?php
// ============================================
// PÁGINA DE DETALHE DO RELÓGIO
// ============================================

// Incluir os dados dos relógios
include 'data/relogios.php';

// Função para encontrar o relógio pelo ID
function findRelogioById($id, $todas_marcas) {
    foreach ($todas_marcas as $marca_slug => $marca) {
        foreach ($marca['relogios'] as $relogio) {
            if ($relogio['id'] == $id) {
                $relogio['marca_slug'] = $marca_slug;
                $relogio['marca_nome'] = $marca['nome'];
                $relogio['marca_logo'] = $marca['logo'];
                return $relogio;
            }
        }
    }
    return null;
}

// Obter o ID do relógio da URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Buscar o relógio
$relogio = findRelogioById($id, $todas_marcas);

// Se não encontrar relógio, redirecionar para a home
if (!$relogio) {
    header('Location: index.php');
    exit;
}

include 'header.php';
?>

<!-- Página de Detalhe -->
<section class="detail-page">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="index.php">Home</a> / 
            <a href="<?php echo $relogio['marca_slug']; ?>.php"><?php echo $relogio['marca_nome']; ?></a> / 
            <span><?php echo $relogio['nome']; ?></span>
        </div>

        <!-- Detalhe Principal -->
        <div class="detail-grid">
            <!-- Imagem do Relógio -->
            <div class="detail-image">
                <div class="detail-image-main">
                    <img src="<?php echo $relogio['imagem']; ?>" alt="<?php echo $relogio['nome']; ?>">
                </div>
            </div>

            <!-- Informações do Relógio -->
            <div class="detail-info">
                <div class="detail-brand">
                    <img src="<?php echo $relogio['marca_logo']; ?>" alt="<?php echo $relogio['marca_nome']; ?>" class="detail-brand-logo">
                    <span class="detail-brand-name"><?php echo $relogio['marca_nome']; ?></span>
                </div>
                
                <h1 class="detail-title"><?php echo $relogio['nome']; ?></h1>
                
                <div class="detail-price"><?php echo $relogio['preco_euro']; ?></div>
                
                <div class="detail-description">
                    <h3>Descrição</h3>
                    <p><?php echo $relogio['descricao']; ?></p>
                </div>

                <!-- Especificações -->
                <div class="detail-specs">
                    <h3>Especificações Técnicas</h3>
                    <ul class="specs-list">
                        <?php foreach ($relogio['especificacoes'] as $key => $value): ?>
                        <li>
                            <span class="spec-name"><?php echo $key; ?>:</span>
                            <span class="spec-value"><?php echo $value; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Botões -->
                <div class="detail-actions">
                    <a href="contacto.php?watch=<?php echo urlencode($relogio['nome']); ?>" class="btn-consultar">
                        <i class="fas fa-calendar-check"></i> Marcar Consulta
                    </a>
                    <button class="btn-favorito" onclick="alert('Adicionado aos favoritos!')">
                        <i class="far fa-heart"></i> Favorito
                    </button>
                </div>

                <!-- Info Adicional -->
                <div class="detail-share">
                    <span>Partilhar:</span>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
        </div>

        <!-- Relógios Relacionados -->
        <div class="related-watches">
            <h2 class="section-title">Relógios Relacionados</h2>
            <div class="divider"></div>
            <div class="related-grid">
                <?php
                // Mostrar outros relógios da mesma marca
                $marca_data = $todas_marcas[$relogio['marca_slug']];
                $count = 0;
                foreach ($marca_data['relogios'] as $other):
                    if ($other['id'] != $id && $count < 3):
                        $count++;
                ?>
                <div class="related-card">
                    <a href="detalhe.php?id=<?php echo $other['id']; ?>">
                        <div class="related-image">
                            <img src="<?php echo $other['imagem']; ?>" alt="<?php echo $other['nome']; ?>">
                        </div>
                        <div class="related-info">
                            <h4><?php echo $other['nome']; ?></h4>
                            <p><?php echo $other['descricao_curta']; ?></p>
                            <span class="related-price"><?php echo $other['preco_euro']; ?></span>
                        </div>
                    </a>
                </div>
                <?php 
                    endif;
                endforeach; 
                ?>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>