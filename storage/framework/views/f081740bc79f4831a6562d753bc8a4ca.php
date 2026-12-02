<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('home')); ?>">KursusKu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('home')); ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning fw-bold" href="<?php echo e(route('public.register')); ?>">Daftar Kursus</a>
                </li>
                
                <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('courses.index')); ?>">Kelola Kursus</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('enrollments.index')); ?>">Pendaftaran</a>
                    </li>
                    <?php if(Auth::user()->role === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-info fw-bold" href="<?php echo e(route('users.index')); ?>">Kelola Akun</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle fw-bold" href="#" data-bs-toggle="dropdown">
                            <?php echo e(Auth::user()->name); ?> (<?php echo e(ucfirst(Auth::user()->role)); ?>)
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="<?php echo e(route('admin.dashboard')); ?>">Dashboard Admin</a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('profile')); ?>">Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary fw-bold px-4" href="<?php echo e(route('login')); ?>">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav><?php /**PATH C:\laragon\www\kursusku-laravel\resources\views/partials/navbar.blade.php ENDPATH**/ ?>