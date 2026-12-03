<?php if(session('success')): ?>
    <div class="flash flash-ok"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="flash flash-err"><?php echo e(session('error')); ?></div>
<?php endif; ?>
<?php /**PATH C:\Users\USER\Downloads\vierraloka\vierraloka\resources\views/partials/flash.blade.php ENDPATH**/ ?>