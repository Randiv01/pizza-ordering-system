<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Pizza King - Edit Pizza</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">

    <link rel="stylesheet" href="<?= base_url('css/main.css') ?>">
</head>

<body>

    <header>
        <h1>Pizza King Admin</h1>
        <nav>
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="/shop">Shop</a></li>
                <li><a href="/admin/pizza/store">Manage Store</a></li>
                <li><a href="<?= base_url('logout') ?>"
                        style="color: #666; background: #eee; padding: 5px 15px; border-radius: 20px;">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="form-container">
            <h2>Edit Pizza</h2>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/pizza/update/' . $pizza['id']) ?>" method="POST"
                enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="title">Pizza Title</label>
                    <input type="text" id="title" name="title" placeholder="e.g., Margherita Special" required
                        value="<?= old('title', $pizza['title']) ?>">
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Describe the pizza ingredients..."
                        required><?= old('description', $pizza['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Price (Rs.)</label>
                    <input type="number" id="price" name="price" step="0.01" placeholder="e.g., 1500.00" required
                        value="<?= old('price', $pizza['price']) ?>">
                </div>

                <div class="form-group">
                    <label for="image">Update Image (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <p style="margin-top: 10px; font-size: 0.9rem; color: #666;">Current Image:</p>
                    <?php
                    $imagePath = $pizza['image'];
                    if (strpos($imagePath, 'images/') !== 0 && strpos($imagePath, 'http') !== 0) {
                        $imagePath = 'images/' . $imagePath;
                    }
                    ?>
                    <img src="<?= base_url($imagePath) ?>" alt="<?= esc($pizza['title']) ?>"
                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; margin-top: 5px;">
                </div>

                <button type="submit" class="submit-btn">Update Pizza</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy;
            <?= date('Y') ?> Pizza King. Admin Dashboard.
        </p>
    </footer>

</body>

</html>