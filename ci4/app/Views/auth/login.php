<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Admin Login
<?= $this->endSection() ?>

<?= $this->section('body_class') ?>admin-body<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="admin-container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
    <div class="form-container" style=" margin: 0;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: var(--primary-color);">Pizza King</h1>
            <p style="color: #666;">Login Portal</p>
        </div>

        <h2>Login</h2>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"
                style="background-color: #d4edda; color: #155724; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="admin@gmail.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="submit-btn" style="margin-top: 1rem;">Login</button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem;">
            <p>Don't have an account? <a href="<?= base_url('register') ?>"
                    style="color: var(--primary-color);">Register here</a></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>