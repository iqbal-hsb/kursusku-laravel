

<?php $__env->startSection('title', 'Kelola Akun'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Kelola Akun Pengguna</h1>
        <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary fw-bold">+ Tambah Akun</a>
    </div>
    <?php if(session('success')): ?> <div class="alert alert-success"><?php echo e(session('success')); ?></div> <?php endif; ?>
    <?php if($errors->any()): ?> <div class="alert alert-danger"><?php echo e($errors->first()); ?></div> <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="py-3 px-4">Nama</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Role</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="px-4 fw-bold"><?php echo e($user->name); ?></td>
                            <td><?php echo e($user->email); ?></td>
                            <td><span class="badge bg-<?php echo e($user->role == 'admin' ? 'danger' : 'success'); ?>"><?php echo e(ucfirst($user->role)); ?></span></td>
                            <td class="text-center">
                                <?php if(auth()->id() !== $user->id): ?>
                                    <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>" onsubmit="return confirm('Hapus akun ini?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">Akun Anda</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kursusku-laravel\resources\views/admin/users/index.blade.php ENDPATH**/ ?>