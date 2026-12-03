<?php $__env->startSection('title', $game ? 'Ubah Game' : 'Upload Game'); ?>

<?php $__env->startSection('content'); ?>
    <section class="panel panel-pad">
        <h1 class="page-title"><?php echo e($game ? 'Ubah Game' : 'Upload Game'); ?></h1>

        <form action="<?php echo e($game ? route('games.update', $game) : route('games.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php if($game): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
            <?php echo $__env->make('games._fields', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Downloads\vierraloka\vierraloka\resources\views/games/form.blade.php ENDPATH**/ ?>