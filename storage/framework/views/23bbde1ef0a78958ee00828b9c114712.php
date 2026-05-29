

<?php $__env->startSection('content'); ?>

<style>

    body{
        background: linear-gradient(135deg, #0F172A, #1E3A8A);
        min-height: 100vh;
    }

    .dashboard-hero{
        background: linear-gradient(135deg, #1E3A8A, #7C3AED);
        border-radius: 30px;
        padding: 60px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 40px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }

    .dashboard-hero::before{
        content: '';
        position: absolute;
        width: 350px;
        height: 350px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
        top: -120px;
        right: -120px;
    }

    .dashboard-title{
        font-size: 3.2rem;
        font-weight: bold;
    }

    .dashboard-subtitle{
        font-size: 1.1rem;
        opacity: 0.9;
        max-width: 700px;
    }

    .dashboard-card{
        border-radius: 25px;
        background: rgba(255,255,255,0.96);
        backdrop-filter: blur(10px);
        transition: 0.4s;
        overflow: hidden;
    }

    .dashboard-card:hover{
        transform: translateY(-10px);
    }

    .dashboard-icon{
        width: 90px;
        height: 90px;
        margin: auto;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.3rem;
        background: linear-gradient(135deg, #1E3A8A, #7C3AED);
        color: white;
        box-shadow: 0 10px 25px rgba(124,58,237,0.4);
    }

    .dashboard-number{
        font-size: 2.8rem;
        font-weight: bold;
        color: #1E3A8A;
    }

    .dashboard-label{
        color: #6B7280;
        font-weight: 500;
        margin-top: 8px;
    }

    .dashboard-box{
        background: rgba(255,255,255,0.96);
        border-radius: 25px;
        padding: 35px;
        margin-top: 35px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }

    .progress{
        height: 14px;
        border-radius: 20px;
        background: #E5E7EB;
    }

    .progress-bar{
        background: linear-gradient(135deg, #1E3A8A, #7C3AED);
    }

    .emotion-item{
        background: #F3F4F6;
        border-radius: 18px;
        padding: 15px 20px;
        margin-bottom: 15px;
        transition: 0.3s;
    }

    .emotion-item:hover{
        transform: scale(1.02);
        background: #E0E7FF;
    }

    .emotion-emoji{
        font-size: 2rem;
    }

    .welcome-box{
        background: linear-gradient(135deg, #111827, #1E3A8A);
        border-radius: 25px;
        color: white;
        padding: 35px;
        margin-top: 35px;
        position: relative;
        overflow: hidden;
    }

    .welcome-box::before{
        content: '';
        position: absolute;
        width: 250px;
        height: 250px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
        right: -80px;
        top: -80px;
    }

</style>

<div class="container py-5">

    <!-- HERO -->

    <div class="dashboard-hero">

        <h1 class="dashboard-title">
            Dashboard Inteligente
        </h1>

        <p class="dashboard-subtitle mt-4">
            Acompanhe métricas emocionais, produtividade, bem-estar mental
            e evolução pessoal em um painel moderno e tecnológico.
        </p>

    </div>

    <!-- CARDS -->

    <div class="row g-4">

        <div class="col-md-3">

            <div class="card dashboard-card border-0 h-100">

                <div class="card-body text-center p-4">

                    <div class="dashboard-icon mb-4">
                        😊
                    </div>

                    <div class="dashboard-number">
                        <?php echo e(isset($humores) ? count($humores) : 0); ?>

                    </div>

                    <div class="dashboard-label">
                        Emoções Registradas
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card dashboard-card border-0 h-100">

                <div class="card-body text-center p-4">

                    <div class="dashboard-icon mb-4">
                        📚
                    </div>

                    <div class="dashboard-number">
                        12
                    </div>

                    <div class="dashboard-label">
                        Metas de Estudos
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card dashboard-card border-0 h-100">

                <div class="card-body text-center p-4">

                    <div class="dashboard-icon mb-4">
                        🚀
                    </div>

                    <div class="dashboard-number">
                        87%
                    </div>

                    <div class="dashboard-label">
                        Produtividade
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card dashboard-card border-0 h-100">

                <div class="card-body text-center p-4">

                    <div class="dashboard-icon mb-4">
                        🧠
                    </div>

                    <div class="dashboard-number">
                        Alta
                    </div>

                    <div class="dashboard-label">
                        Saúde Mental
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- EVOLUÇÃO -->

    <div class="dashboard-box">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="fw-bold">
                Evolução Semanal
            </h3>

            <span class="badge bg-primary p-2">
                Atualizado Hoje
            </span>

        </div>

        <p class="text-muted">
            Seu equilíbrio emocional melhorou significativamente nesta semana.
        </p>

        <div class="progress mt-4">

            <div class="progress-bar" style="width: 82%"></div>

        </div>

        <div class="mt-3 fw-bold text-primary">
            82% de evolução emocional
        </div>

    </div>

    <!-- HISTÓRICO -->

    <div class="dashboard-box">

        <h3 class="fw-bold mb-4">
            Últimas Emoções Registradas
        </h3>

        <?php if(isset($humores) && count($humores) > 0): ?>

            <?php $__currentLoopData = $humores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $humor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div class="emotion-item d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="fw-bold mb-1">
                            <?php echo e($humor->nome); ?>

                        </h5>

                        <span class="text-muted">
                            <?php echo e($humor->emocao); ?>

                        </span>

                    </div>

                    <div class="emotion-emoji">

                        <?php echo e(explode(' ', $humor->emocao)[0]); ?>


                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php else: ?>

            <div class="alert alert-light border">
                Nenhuma emoção registrada ainda.
            </div>

        <?php endif; ?>

    </div>

    <!-- MENSAGEM -->

    <div class="welcome-box">

        <h2 class="fw-bold">
            Bem-vindo ao futuro da saúde emocional 💜
        </h2>

        <p class="mt-3 fs-5">
            O ConectaMente utiliza tecnologia, design moderno e acompanhamento
            inteligente para ajudar usuários a manter equilíbrio emocional,
            foco e produtividade.
        </p>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/dashboard.blade.php ENDPATH**/ ?>