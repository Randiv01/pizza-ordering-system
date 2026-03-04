<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>Edit Pizza<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="admin-page-wrapper">

    <!-- Admin Top Bar -->
    <div class="admin-topbar">
        <div class="admin-topbar-inner">
            <div class="admin-topbar-left">
                <a href="<?= base_url('admin/pizza/store') ?>" class="admin-back-link">
                    &#8592; Back to Store
                </a>
                <span class="admin-breadcrumb-sep">/</span>
                <span class="admin-breadcrumb-current">Edit Pizza</span>
            </div>
            <a href="<?= base_url('admin/pizza/store') ?>" class="admin-btn btn-admin-secondary">
                Manage Store
            </a>
        </div>
    </div>

    <!-- Page Content -->
    <div class="admin-form-page">
        <div class="admin-form-card">

            <!-- Card Header -->
            <div class="admin-form-card-header">
                <div class="admin-form-card-icon">✏️</div>
                <div>
                    <h2 class="admin-form-card-title">Edit Pizza</h2>
                    <p class="admin-form-card-subtitle">Update the details for "<?= esc($pizza['title']) ?>"</p>
                </div>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/pizza/update/' . $pizza['id']) ?>" method="POST"
                enctype="multipart/form-data" class="admin-pizza-form">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="title">Pizza Title</label>
                    <input type="text" id="title" name="title" placeholder="e.g., Margherita Special" required
                        value="<?= old('title', $pizza['title']) ?>">
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"
                        placeholder="Describe the pizza ingredients and flavors..."
                        required><?= old('description', $pizza['description']) ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Price (Rs.)</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" placeholder="e.g., 1500.00"
                            required value="<?= old('price', $pizza['price']) ?>">
                    </div>
                </div>

                <!-- Current Image Preview -->
                <div class="form-group">
                    <label>Current Image</label>
                    <?php
                    $imagePath = $pizza['image'];
                    if (strpos($imagePath, 'images/') !== 0 && strpos($imagePath, 'http') !== 0) {
                        $imagePath = 'images/' . $imagePath;
                    }
                    ?>
                    <div class="current-image-wrapper">
                        <img src="<?= base_url($imagePath) ?>" alt="<?= esc($pizza['title']) ?>"
                            class="current-pizza-image">
                        <span class="current-image-label">Current image</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="image">Replace Image <span class="optional-label">(optional)</span></label>
                    <div class="file-upload-wrapper" id="fileUploadWrapper">
                        <input type="file" id="image" name="image" accept="image/*" class="file-upload-input"
                            onchange="previewImage(event)">
                        <div class="file-upload-placeholder" id="fileUploadPlaceholder">
                            <span class="file-upload-icon">📷</span>
                            <span>Click to upload a new image</span>
                            <span class="file-upload-hint">PNG, JPG, WEBP up to 5MB</span>
                        </div>
                        <img id="imagePreview" class="file-upload-preview" src="" alt="New Preview"
                            style="display:none;">
                    </div>
                </div>

                <div class="admin-form-actions">
                    <a href="<?= base_url('admin/pizza/store') ?>" class="admin-btn btn-admin-secondary">Cancel</a>
                    <button type="submit" class="admin-btn btn-admin-primary">Update Pizza</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('fileUploadPlaceholder');
        const file = event.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        }
    }
</script>
<?= $this->endSection() ?>