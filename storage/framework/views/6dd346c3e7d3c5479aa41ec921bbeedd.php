

<?php $__env->startSection('content'); ?>

<style>

    body{
        background: linear-gradient(135deg, #1E3A8A, #7C3AED);
    }

    .meta-box{
        background: white;
        border-radius: 25px;
        padding: 40px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    }

    .titulo{
        color: #1E3A8A;
        font-size: 50px;
        font-weight: bold;
    }

    .meta-item{
        background: #F3F4F6;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 20px;
        transition: 0.3s;
    }

    .meta-item:hover{
        transform: scale(1.02);
    }

</style>

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="titulo">
            📚 Metas de Estudos
        </h1>

        <p class="text-light fs-5">
            Organize seus objetivos e acompanhe sua evolução
        </p>

    </div>

    <div class="meta-box">

        <?php $__currentLoopData = $metas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div class="meta-item">

                <h4 class="fw-bold">
                    <?php echo e($meta['titulo']); ?>

                </h4>

                <p class="mb-0">
                    Status:
                    <strong>
                        <?php echo e($meta['status']); ?>

                    </strong>
                </p>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/metas.blade.php ENDPATH**/ ?>