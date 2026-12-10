<!DOCTYPE html>
<html lang="tr">

<?php echo $__env->make('backend.layouts.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<body id="page-top" class="modern-admin">
  <div id="wrapper">
    <?php echo $__env->make('backend.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <?php echo $__env->make('backend.layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->yieldContent('main-content'); ?>
      </div>
      <!-- End of Main Content -->
      
      <?php echo $__env->make('backend.layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>

</html>
<?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/layouts/master.blade.php ENDPATH**/ ?>