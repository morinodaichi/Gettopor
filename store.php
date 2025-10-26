<?php
// ==========================================================================
// VERSALLES RPG - O MERCADO DE MARAVILHAS (Store) (v2.1 - Conectado + Creator Callout)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Mercado';
// Ordem correta: bootstrap -> auth_guard -> header
require_once 'core/bootstrap.php'; // Já conecta ao $pdo
require_once 'core/auth_guard.php';
require_once 'core/header.php'; // Já tem $currentUser

// --- 2. LÓGICA DE DADOS (DADOS REAIS DO DB) ---

// Buscar Item em Destaque (Pega o primeiro marcado como is_featured)
$stmt_featured = $pdo->prepare("SELECT * FROM products WHERE is_featured = 1 ORDER BY release_date DESC, created_at DESC LIMIT 1");
$stmt_featured->execute();
$featuredItem = $stmt_featured->fetch();

// Buscar Novos Lançamentos (para a sidebar - Pega os 3 mais recentes)
$stmt_releases = $pdo->prepare("SELECT id, title, category, image_cover, slug FROM products ORDER BY release_date DESC, created_at DESC LIMIT 3");
$stmt_releases->execute();
$newReleases = $stmt_releases->fetchAll();

// Buscar Sistemas Populares (para o carrossel - Pega até 5 marcados como is_popular)
$stmt_popular = $pdo->prepare("SELECT id, title, image_cover, slug FROM products WHERE is_popular = 1 ORDER BY title ASC LIMIT 5");
$stmt_popular->execute();
$popularSystems = $stmt_popular->fetchAll();

// Buscar Novas Aventuras (para o carrossel - Pega até 5 da categoria 'Aventura')
$stmt_adventures = $pdo->prepare("SELECT id, title, image_cover, slug FROM products WHERE category = 'Aventura' ORDER BY release_date DESC, created_at DESC LIMIT 5");
$stmt_adventures->execute();
$newAdventures = $stmt_adventures->fetchAll();

// Função auxiliar para obter URL da imagem
// TODO: Ajuste o $basePath se suas imagens de PRODUTOS não estiverem em /systems/
function getProductImageUrl($filename, $type = 'cover') {
    // Tenta primeiro uma pasta de produtos, depois a de sistemas como fallback
    $productBasePath = 'assets/img/products/';
    $systemBasePath = 'assets/img/systems/';
    
    if ($filename && file_exists($productBasePath . $filename)) {
        return $productBasePath . sanitize($filename);
    } elseif ($filename && file_exists($systemBasePath . $filename)) { // Fallback para pasta 'systems'
        return $systemBasePath . sanitize($filename);
    }
    
    // Retorna um placeholder se a imagem não for encontrada em nenhum lugar
    return $type === 'banner' ? 'https://placehold.co/1200x600/0a0f1e/E8C468?text=Banner+Indisponivel' : 'https://placehold.co/300x400/0a0f1e/E8C468?text=Capa+Indisponivel';
}

?>

<div class="store-container">
    <header class="store-header">
        <h1>Bem-vindo ao Mercado, <span>@<?= sanitize($currentUser['username']) ?></span></h1>
    </header>

    <section class="creator-callout" style="background: var(--transparent-dark); border: 1px solid rgba(232, 196, 104, 0.2); border-radius: 16px; padding: 2rem; text-align: center; margin-bottom: 3rem; backdrop-filter: blur(10px);">
        <h2 style="font-family: var(--font-title); font-size: 1.8rem; color: var(--vintage-gold); margin-bottom: 0.75rem;">Torne-se um Criador Oficial Versalles!</h2>
        <p style="font-weight: 200; color: var(--gray-whisper); max-width: 700px; margin: 0 auto 1.5rem auto; line-height: 1.6;">
            Publique suas criações na maior plataforma de RPG da América Latina e receba 97% das suas vendas. Explore as possibilidades e compartilhe sua visão com a comunidade.
        </p>
        <a href="creator-program.php" class="cta-button" style="font-size: 1rem; padding: 0.8rem 2rem;">Saiba Mais</a>
        </section>
    <div class="store-grid">

        <div class="store-main-column">

            <?php if ($featuredItem): ?>
                <a href="product.php?slug=<?= $featuredItem['slug'] ?>" class="featured-item-card" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?= getProductImageUrl($featuredItem['image_banner'], 'banner') ?>');">
                    <div class="featured-content">
                        <h2><?= sanitize($featuredItem['title']) ?></h2>
                        <p><?= sanitize(substr($featuredItem['description'], 0, 150)) . (strlen($featuredItem['description']) > 150 ? '...' : '') ?></p>
                        <span class="featured-buy-button">R$ <?= number_format($featuredItem['price'], 2, ',', '.') ?> - Ver Mais</span>
                    </div>
                </a>
            <?php else: ?>
                <div class="featured-item-card" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?= getProductImageUrl('logo-versalles.png', 'banner') ?>');">
                    <div class="featured-content">
                        <h2>Explorando o Mercado</h2>
                        <p>Descubra novos sistemas, aventuras e ferramentas para suas próximas lendas.</p>
                    </div>
                </div>
            <?php endif; ?>


            <?php if ($popularSystems): ?>
            <section class="store-section">
                <header class="store-section-header">
                    <h2>Sistemas Populares</h2>
                    <a href="#">Ver todos</a>
                </header>
                <div class="store-carousel">
                    <?php foreach ($popularSystems as $system): ?>
                        <a href="product.php?slug=<?= $system['slug'] ?>" class="product-card">
                            <img src="<?= getProductImageUrl($system['image_cover']) ?>" alt="Capa de <?= sanitize($system['title']) ?>" class="product-card-image">
                            <h3 class="product-card-title"><?= sanitize($system['title']) ?></h3>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <?php if ($newAdventures): ?>
            <section class="store-section">
                <header class="store-section-header">
                    <h2>Novas Crônicas e Aventuras</h2>
                    <a href="#">Ver todas</a>
                </header>
                <div class="store-carousel">
                    <?php foreach ($newAdventures as $adventure): ?>
                        <a href="product.php?slug=<?= $adventure['slug'] ?>" class="product-card">
                            <img src="<?= getProductImageUrl($adventure['image_cover']) ?>" alt="Capa de <?= sanitize($adventure['title']) ?>" class="product-card-image">
                            <h3 class="product-card-title"><?= sanitize($adventure['title']) ?></h3>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php else: ?>
                 <section class="store-section">
                    <header class="store-section-header">
                        <h2>Novas Crônicas e Aventuras</h2>
                    </header>
                     <p style="padding: 1rem 0.5rem; color: var(--gray-whisper); font-weight: 200;">Nenhuma aventura publicada ainda. Fique de olho!</p>
                 </section>
            <?php endif; ?>

        </div>

        <div class="store-sidebar-column">
            <?php if ($newReleases): ?>
            <div class="profile-widget"> <div class="widget-header"><h2>Novos Lançamentos</h2></div>
                <div class="widget-body" style="padding: 0 1.5rem;"> <ul class="sidebar-list">
                        <?php foreach ($newReleases as $item): ?>
                            <li class="sidebar-item">
                                <a href="product.php?slug=<?= $item['slug'] ?>" style="display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit;"> <img src="<?= getProductImageUrl($item['image_cover']) ?>" alt="Capa de <?= sanitize($item['title']) ?>" class="sidebar-item-thumb" style="width: 60px; height: 80px; object-fit: cover; border-radius: 4px; flex-shrink: 0;"> <div class="sidebar-item-info">
                                        <h3 style="margin-bottom: 0.1rem; font-size: 0.95rem;"><?= sanitize($item['title']) ?></h3> <p style="font-size: 0.8rem;"><?= sanitize($item['category']) ?></p> </div>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>