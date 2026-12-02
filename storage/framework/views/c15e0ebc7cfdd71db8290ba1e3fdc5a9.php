

<?php $__env->startSection('title', 'Profil Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                
                
                <div class="card-body p-4 text-center border-bottom">
                    <div class="mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex justify-content-center align-items-center" style="width: 80px; height: 80px; font-size: 32px;">
                            <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                        </div>
                    </div>
                    <h4 class="fw-bold"><?php echo e(Auth::user()->name); ?></h4>
                    <p class="text-muted mb-1"><?php echo e(Auth::user()->email); ?></p>
                    <span class="badge bg-secondary"><?php echo e(ucfirst(Auth::user()->role)); ?></span>
                </div>

                
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Informasi Akun</h5>

                    
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('admin.profile.update')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" value="<?php echo e(old('name', Auth::user()->name)); ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" value="<?php echo e(old('email', Auth::user()->email)); ?>" class="form-control" required>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold text-muted mb-3">Ganti Password (Opsional)</h6>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak ingin ganti password">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang password baru">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Perubahan</button>
                        </div>
                    </form>
                    
                    
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-3">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline-danger w-100 fw-bold">Logout</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kursusku-laravel\resources\views/admin/profile.blade.php ENDPATH**/ ?>