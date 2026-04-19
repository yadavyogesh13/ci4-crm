<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Customer</h5>
                <a href="<?= base_url('/customers') ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            <div class="card-body">
                <form action="<?= base_url('/customers/update/' . $customer['id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control <?= (isset(session('error')['name'])) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= old('name', $customer['name']) ?>" required>
                        <?php if (isset(session('error')['name'])): ?>
                            <div class="invalid-feedback"><?= session('error')['name'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="mobile" class="form-label">Mobile Number</label>
                        <input type="text" class="form-control <?= (isset(session('error')['mobile'])) ? 'is-invalid' : '' ?>" id="mobile" name="mobile" value="<?= old('mobile', $customer['mobile']) ?>" required>
                        <?php if (isset(session('error')['mobile'])): ?>
                            <div class="invalid-feedback"><?= session('error')['mobile'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control <?= (isset(session('error')['email'])) ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= old('email', $customer['email']) ?>" required>
                        <?php if (isset(session('error')['email'])): ?>
                            <div class="invalid-feedback"><?= session('error')['email'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" class="form-control <?= (isset(session('error')['city'])) ? 'is-invalid' : '' ?>" id="city" name="city" value="<?= old('city', $customer['city']) ?>" required>
                        <?php if (isset(session('error')['city'])): ?>
                            <div class="invalid-feedback"><?= session('error')['city'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-info text-white">Update Customer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
