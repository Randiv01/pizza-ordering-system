<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Store - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/main.css') ?>">
</head>

<body class="admin-body">
    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">Pizza Store Management</h1>
            <div style="display: flex; gap: 10px; align-items: center;">
                <a href="/" style="text-decoration: none; color: #666; font-weight: 500;">View Site</a>
                <a href="<?= base_url('logout') ?>" class="admin-btn" style="background: #eee; color: #333;">Logout</a>
                <a href="<?= base_url('admin/pizza/add') ?>" class="admin-btn btn-admin-primary">+ Add New Pizza</a>
            </div>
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
                        <th>ID</th>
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
                                <td>
                                    <?= esc($pizza['id']) ?>
                                </td>
                                <td>
                                    <?php
                                    $imagePath = $pizza['image'];
                                    // If image doesn't start with images/, and it's not a full URL, try prepending images/
                                    if (strpos($imagePath, 'images/') !== 0 && strpos($imagePath, 'http') !== 0) {
                                        $imagePath = 'images/' . $imagePath;
                                    }
                                    ?>
                                    <img src="<?= base_url($imagePath) ?>" alt="<?= esc($pizza['title']) ?>" class="pizza-img"
                                        onerror="this.onerror=null;this.src='<?= base_url('images/default_pizza.jpg') ?>'">
                                </td>
                                <td><strong>
                                        <?= esc($pizza['title']) ?>
                                    </strong></td>
                                <td>
                                    <?= esc(substr($pizza['description'], 0, 50)) ?>
                                    <?= strlen($pizza['description']) > 50 ? '...' : '' ?>
                                </td>
                                <td class="price">$
                                    <?= esc(number_format($pizza['price'], 2)) ?>
                                </td>
                                <td class="actions">
                                    <a href="<?= base_url('admin/pizza/edit/' . esc($pizza['id'])) ?>"
                                        class="btn btn-update btn-sm">Update</a>
                                    <a href="<?= base_url('admin/pizza/delete/' . esc($pizza['id'])) ?>"
                                        class="btn btn-delete btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this pizza?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No pizzas found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>