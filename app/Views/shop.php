<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Shop
<?= $this->endSection() ?>

<?= $this->section('description') ?>
Shop delicious pizzas at Pizza King
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="hero hero-shop">
</div>

<section id="menu" class="section">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div
                style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #c3e6cb; text-align: center;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <h2 class="section-title">Pizza Menu</h2>
        <div class="menu-items">
            <?php if (!empty($pizzas)): ?>
                <?php foreach ($pizzas as $pizza): ?>
                    <div class="menu-item">
                        <?php
                        $imagePath = $pizza['image'];
                        if (strpos($imagePath, 'images/') !== 0 && strpos($imagePath, 'http') !== 0) {
                            $imagePath = 'images/' . $imagePath;
                        }
                        ?>
                        <img src="<?= base_url($imagePath) ?>" alt="<?= esc($pizza['title']) ?>"
                            onerror="this.onerror=null;this.src='<?= base_url('shop-hero.jpg') ?>'">
                        <h3><?= esc($pizza['title']) ?></h3>
                        <p><?= esc($pizza['description']) ?></p>
                        <span class="price-tag">Rs. <?= number_format($pizza['price'], 2) ?></span>
                        <button class="btn-buy">Add to Cart</button>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center" style="grid-column: 1 / -1;">
                    <p>No pizzas available at the moment. Please check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>