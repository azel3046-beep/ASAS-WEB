<?php $__env->startSection('title', 'Search'); ?>

<?php $__env->startSection('content'); ?>
    <form action="<?php echo e(route('search')); ?>" method="GET" class="search-page">
        <input type="hidden" name="tab" value="<?php echo e($tab); ?>">
        <div class="input input-lg"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'search','size' => 15]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search','size' => 15]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Cari game atau akun..." autofocus></div>
    </form>

    <div class="seg">
        <a href="<?php echo e(route('search', ['q' => $q, 'tab' => 'game'])); ?>" class="<?php echo e($tab === 'game' ? 'active' : ''); ?>">Game</a>
        <a href="<?php echo e(route('search', ['q' => $q, 'tab' => 'akun'])); ?>" class="<?php echo e($tab === 'akun' ? 'active' : ''); ?>">Akun</a>
    </div>

    <?php if($tab === 'game'): ?>
        <h2 class="section-title">Hasil</h2>
        <?php if($games->isEmpty()): ?>
            <p class="empty">Game tidak ditemukan.</p>
        <?php else: ?>
            <div class="grid-cards">
                <?php $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('partials.game-card', ['game' => $game, 'manage' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <h2 class="section-title">Akun</h2>
        <?php if($users->isEmpty()): ?>
            <p class="empty">Akun tidak ditemukan.</p>
        <?php else: ?>
            <div class="user-list">
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($u->id === auth()->id() ? route('profile') : route('users.show', $u)); ?>" class="user-row">
                        <span class="avatar avatar-sm"><?php if($u->avatar_url): ?><img src="<?php echo e($u->avatar_url); ?>" alt=""><?php else: ?> <?php echo e($u->initial); ?> <?php endif; ?></span>
                        <span>
                            <strong><?php echo e($u->name); ?></strong>
                            <small class="muted">&#64;<?php echo e($u->username); ?></small>
                        </span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Downloads\vierraloka\vierraloka\resources\views/search.blade.php ENDPATH**/ ?>