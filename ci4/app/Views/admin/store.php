<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>Manage Store<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="admin-container">

    <!-- Page Header -->
    <div class="admin-header">
        <div>
            <h1 class="admin-title">Pizza Store Management</h1>
            <p style="color:#888; margin-top:4px; font-size:0.9rem;">Manage your menu items from here</p>
        </div>
        <a href="<?= base_url('admin/pizza/add') ?>" class="admin-btn btn-admin-primary">
            &#43; Add New Pizza
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="admin-card">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pizzas) && is_array($pizzas)): ?>
                    <?php foreach ($pizzas as $pizza): ?>
                        <tr>
                            <td style="color:#aaa; font-size:0.85rem;"><?= esc($pizza['id']) ?></td>
                            <td>
                                <?php
                                $imagePath = $pizza['image'];
                                if (strpos($imagePath, 'images/') !== 0 && strpos($imagePath, 'http') !== 0) {
                                    $imagePath = 'images/' . $imagePath;
                                }
                                ?>
                                <img src="<?= base_url($imagePath) ?>" alt="<?= esc($pizza['title']) ?>" class="pizza-img"
                                    onerror="this.onerror=null;this.src='<?= base_url('images/default_pizza.jpg') ?>'">
                            </td>
                            <td><strong><?= esc($pizza['title']) ?></strong></td>
                            <td style="color:#666; font-size:0.9rem;">
                                <?= esc(substr($pizza['description'], 0, 60)) ?>
                                <?= strlen($pizza['description']) > 60 ? '…' : '' ?>
                            </td>
                            <td>
                                <span style="font-weight:700; color:var(--primary-color);">
                                    Rs. <?= esc(number_format($pizza['price'], 2)) ?>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex; gap:8px;">
                                    <a href="<?= base_url('admin/pizza/edit/' . esc($pizza['id'])) ?>"
                                        class="admin-btn btn-update" style="font-size:0.82rem; padding:0.4rem 0.9rem;">Edit</a>
                                    <a href="<?= base_url('admin/pizza/delete/' . esc($pizza['id'])) ?>"
                                        class="admin-btn btn-delete" style="font-size:0.82rem; padding:0.4rem 0.9rem;"
                                        onclick="return confirm('Delete this pizza permanently?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#aaa; padding:3rem;">
                            No pizzas found. <a href="<?= base_url('admin/pizza/add') ?>"
                                style="color:var(--primary-color);">Add one now →</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
<?= $this->endSection() ?>