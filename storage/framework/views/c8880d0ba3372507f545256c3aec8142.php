<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
    <?php if($featured): ?>
        <section class="hero <?php echo e($featured->cover_url ? 'hero-img' : $featured->gradient); ?>"
                 <?php if($featured->cover_url): ?> style="background-image:url('<?php echo e($featured->cover_url); ?>')" <?php endif; ?>>
            <div class="hero-body">
                <span class="tag"><?php echo e($featured->category?->name); ?></span>
                <h1><?php echo e($featured->title); ?></h1>
                <p><?php echo e(\Illuminate\Support\Str::limit($featured->description, 140)); ?></p>
                <div class="row gap">
                    <a href="<?php echo e($featured->itch_url); ?>" target="_blank" rel="noopener" class="btn btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'external','size' => 12]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'external','size' => 12]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Buka di itch.io</a>
                    <a href="<?php echo e(route('games.show', $featured)); ?>" class="btn btn-sm btn-light">Lihat Detail</a>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <div class="chips">
        <a href="<?php echo e(route('home')); ?>" class="chip <?php echo e(!$active ? 'active' : ''); ?>">Semua</a>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('home', ['kategori' => $c->slug])); ?>" class="chip <?php echo e($active === $c->slug ? 'active' : ''); ?>"><?php echo e($c->name); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <h2 class="section-title">Terbaru</h2>

    <?php if($games->isEmpty()): ?>
        <p class="empty">Belum ada game di kategori ini.</p>
    <?php else: ?>
        <div class="grid-cards">
            <?php $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('partials.game-card', ['game' => $game, 'manage' => $game->user_id === auth()->id()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php echo e($games->links()); ?>

    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Downloads\vierraloka\vierraloka\resources\views/home.blade.php ENDPATH**/ ?>