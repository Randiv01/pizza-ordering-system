<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Admin Registration
<?= $this->endSection() ?>

<?= $this->section('body_class') ?>admin-body<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="admin-container"
    style="display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 2rem 0;">
    <div class="form-container" style="max-width: 500px; margin: 0; padding: 2rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: var(--primary-color);">Pizza King</h1>
            <p style="color: #666;">Register Portal</p>
        </div>

        <h2>Register</h2>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('register') ?>" method="POST">
            <?= csrf_field() ?>

            <div style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label for="fname">First Name</label>
                    <input type="text" id="fname" name="fname" placeholder="John" value="<?= old('fname') ?>" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label for="lname">Last Name</label>
                    <input type="text" id="lname" name="lname" placeholder="Doe" value="<?= old('lname') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="example@gmail.com" value="<?= old('email') ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; background: white;">
                    <option value="" disabled <?= old('gender') == '' ? 'selected' : '' ?>>Select Gender</option>
                    <option value="Male" <?= old('gender') == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= old('gender') == 'Female' ? 'selected' : '' ?>>Female</option>
                    <option value="Other" <?= old('gender') == 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob" value="<?= old('dob') ?>" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password"
                    required>
            </div>

            <button type="submit" class="submit-btn" style="margin-top: 1rem; width: 100%;">Register</button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem;">
            <p>Already have an account? <a href="<?= base_url('login') ?>" style="color: var(--primary-color);">Login
                    here</a></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>