
<?php $__env->startSection('title', 'Login - FinClass'); ?>

<?php $__env->startSection('guest_content'); ?>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-3" style="background: linear-gradient(135deg, #212529 0%, #3333FF 100%);">
    <div class="card shadow-lg" style="width: 100%; max-width: 420px;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                     style="width: 64px; height: 64px; font-size: 1.75rem;">
                    <i class="fas fa-wallet"></i>
                </div>
                <h4 class="fw-bold mb-1">FinClass</h4>
                <p class="text-muted small mb-0">Financial Class Management System</p>
            </div>

            <?php if($errors->has('login')): ?>
                <div class="alert alert-danger py-2 small mb-3">
                    <i class="fas fa-exclamation-circle me-1"></i><?php echo e($errors->first('login')); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" class="form-control" id="email" name="email" 
                               placeholder="nama@email.com" value="<?php echo e(old('email')); ?>" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Password" required>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk
                </button>
            </form>

            <hr class="my-4">
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\FinClass1\resources\views/auth/login.blade.php ENDPATH**/ ?>