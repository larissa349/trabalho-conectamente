

<?php $__env->startSection('content'); ?>

<style>
    body{
        background: #F3F4F6;
    }

    .hero-relatorio{
        background: linear-gradient(135deg, #1E3A8A, #7C3AED);
        border-radius: 25px;
        padding: 60px;
        color: white;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .card-relatorio{
        border: none;
        border-radius: 25px;
        transition: 0.3s;
        overflow: hidden;
    }

    .card-relatorio:hover{
        transform: translateY(-5px);
    }

    .icone{
        font-size: 55px;
    }

    .status{
        padding: 8px 18px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: bold;
    }

    .positivo{
        background: #DCFCE7;
        color: #166534;
    }

    .medio{
        background: #FEF3C7;
        color: #92400E;
    }

    .baixo{
        background: #FEE2E2;
        color: #991B1B;
    }

    .grafico{
        height: 12px;
        border-radius: 20px;
        background: #E5E7EB;
        overflow: hidden;
    }

    .grafico-barra{
        height: 100%;
        background: linear-gradient(90deg,#60A5FA,#7C3AED);
    }
</style>

<div class="container py-5">

    <div class="hero-relatorio text-center">
        <h1 class="fw-bold display-5 mb-3">
            📊 Relatórios Inteligentes
        </h1>

        <p class="fs-5">
            Acompanhe desempenho emocional, produtividade,
            metas e evolução dos estudantes em tempo real.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card card-relatorio shadow-lg h-100">
                <div class="card-body p-4">

                    <div class="icone mb-3">
                        😊
                    </div>

                    <h4 class="fw-bold">
                        Bem-estar emocional
                    </h4>

                    <p class="text-muted">
                        O sistema detectou melhora emocional
                        de 82% durante a semana.
                    </p>

                    <div class="grafico mb-3">
                        <div class="grafico-barra" style="width:82%"></div>
                    </div>

                    <span class="status positivo">
                        Excelente
                    </span>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-relatorio shadow-lg h-100">
                <div class="card-body p-4">

                    <div class="icone mb-3">
                        📚
                    </div>

                    <h4 class="fw-bold">
                        Desempenho escolar
                    </h4>

                    <p class="text-muted">
                        O rendimento aumentou em matérias
                        de tecnologia e programação.
                    </p>

                    <div class="grafico mb-3">
                        <div class="grafico-barra" style="width:68%"></div>
                    </div>

                    <span class="status medio">
                        Bom
                    </span>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-relatorio shadow-lg h-100">
                <div class="card-body p-4">

                    <div class="icone mb-3">
                        🎯
                    </div>

                    <h4 class="fw-bold">
                        Metas concluídas
                    </h4>

                    <p class="text-muted">
                        Algumas metas ainda precisam de
                        mais atenção e foco.
                    </p>

                    <div class="grafico mb-3">
                        <div class="grafico-barra" style="width:45%"></div>
                    </div>

                    <span class="status baixo">
                        Atenção
                    </span>

                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-lg border-0 rounded-5 mt-5">
        <div class="card-body p-5">

            <h2 class="fw-bold mb-4">
                📈 Resumo Geral
            </h2>

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Área</th>
                        <th>Resultado</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>Controle emocional</td>
                        <td>82%</td>
                        <td>
                            <span class="status positivo">
                                Excelente
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>Produtividade</td>
                        <td>68%</td>
                        <td>
                            <span class="status medio">
                                Bom
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>Metas concluídas</td>
                        <td>45%</td>
                        <td>
                            <span class="status baixo">
                                Atenção
                            </span>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/relatorios.blade.php ENDPATH**/ ?>