

<?php $__env->startSection('content'); ?>

<section class="funcionalidades-section py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="badge funcionalidade-badge px-4 py-2 mb-3">
                SISTEMA INTELIGENTE
            </span>

            <h1 class="titulo-funcionalidades fw-bold">
                Funcionalidades do
                <span>ConectaMente</span>
            </h1>

            <p class="subtitulo-funcionalidades mt-3">
                Recursos modernos para produtividade,
                saúde emocional e organização estudantil.
            </p>

        </div>

        <div class="row g-4">

            <!-- CONTROLE EMOCIONAL -->
            <div class="col-lg-4 col-md-6">

                <div class="card funcionalidade-card h-100 border-0">

                    <div class="card-body">

                        <div class="funcionalidade-icon">
                            😊
                        </div>

                        <h3 class="funcionalidade-title">
                            Controle Emocional
                        </h3>

                        <p class="funcionalidade-text">
                            Registre emoções diariamente
                            e acompanhe sua evolução.
                        </p>

                        <a href="/controle-emocional"
                           class="btn funcionalidade-btn">
                            Acessar
                        </a>

                    </div>

                </div>

            </div>

            <!-- METAS -->
            <div class="col-lg-4 col-md-6">

                <div class="card funcionalidade-card h-100 border-0">

                    <div class="card-body">

                        <div class="funcionalidade-icon">
                            🎯
                        </div>

                        <h3 class="funcionalidade-title">
                            Metas de Estudos
                        </h3>

                        <p class="funcionalidade-text">
                            Organize tarefas, objetivos
                            e acompanhe progresso.
                        </p>

                        <a href="/metas"
                           class="btn funcionalidade-btn">
                            Acessar
                        </a>

                    </div>

                </div>

            </div>

            <!-- RELATÓRIOS -->
            <div class="col-lg-4 col-md-6">

                <div class="card funcionalidade-card h-100 border-0">

                    <div class="card-body">

                        <div class="funcionalidade-icon">
                            📊
                        </div>

                        <h3 class="funcionalidade-title">
                            Relatórios
                        </h3>

                        <p class="funcionalidade-text">
                            Visualize relatórios completos
                            e análises inteligentes.
                        </p>

                        <a href="/relatorios"
                           class="btn funcionalidade-btn">
                            Acessar
                        </a>

                    </div>

                </div>

            </div>

            <!-- ASSISTENTE IA -->
            <div class="col-lg-6 col-md-6">

                <div class="card funcionalidade-card h-100 border-0">

                    <div class="card-body">

                        <div class="funcionalidade-icon">
                            🤖
                        </div>

                        <h3 class="funcionalidade-title">
                            Assistente IA
                        </h3>

                        <p class="funcionalidade-text">
                            Receba ajuda inteligente para
                            estudos e produtividade.
                        </p>

                        <a href="/assistente"
                           class="btn funcionalidade-btn">
                            Acessar
                        </a>

                    </div>

                </div>

            </div>

            <!-- DASHBOARD -->
            <div class="col-lg-3 col-md-6">

                <div class="card funcionalidade-card h-100 border-0">

                    <div class="card-body">

                        <div class="funcionalidade-icon">
                            🚀
                        </div>

                        <h3 class="funcionalidade-title">
                            Dashboard
                        </h3>

                        <p class="funcionalidade-text">
                            Painel inteligente do sistema.
                        </p>

                        <a href="/dashboard"
                           class="btn funcionalidade-btn">
                            Acessar
                        </a>

                    </div>

                </div>

            </div>

            <!-- CONFIGURAÇÕES -->
            <div class="col-lg-3 col-md-6">

                <div class="card funcionalidade-card h-100 border-0">

                    <div class="card-body">

                        <div class="funcionalidade-icon">
                            ⚙️
                        </div>

                        <h3 class="funcionalidade-title">
                            Configurações
                        </h3>

                        <p class="funcionalidade-text">
                            Personalize aparência
                            e preferências do sistema.
                        </p>

                        <a href="/configuracoes"
                           class="btn funcionalidade-btn">
                            Acessar
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<style>

.funcionalidades-section{
    min-height:100vh;
    background:
    linear-gradient(rgba(15,23,42,0.96),
    rgba(15,23,42,0.96)),
    url('/images/logo.png');

    background-size:cover;
    background-position:center;
    color:white;
}

.funcionalidade-badge{
    background:#7C3AED;
    color:white;
    border-radius:30px;
    font-size:14px;
}

.titulo-funcionalidades{
    font-size:55px;
    color:white;
}

.titulo-funcionalidades span{
    color:#60A5FA;
}

.subtitulo-funcionalidades{
    color:#d1d5db;
    font-size:18px;
}

.funcionalidade-card{
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(12px);
    border-radius:25px;
    transition:0.4s;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.funcionalidade-card:hover{
    transform:translateY(-10px);
    border:1px solid #60A5FA;
}

.funcionalidade-card .card-body{
    padding:35px;
}

.funcionalidade-icon{
    width:80px;
    height:80px;
    background:linear-gradient(135deg,#1E3A8A,#7C3AED);
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:35px;
    margin-bottom:25px;
}

.funcionalidade-title{
    font-size:28px;
    font-weight:bold;
    margin-bottom:15px;
}

.funcionalidade-text{
    color:#d1d5db;
    line-height:1.8;
    margin-bottom:25px;
}

.funcionalidade-btn{
    background:linear-gradient(135deg,#1E3A8A,#7C3AED);
    border:none;
    color:white;
    padding:12px 30px;
    border-radius:15px;
    font-weight:bold;
    transition:0.3s;
}

.funcionalidade-btn:hover{
    transform:scale(1.05);
    color:white;
    background:linear-gradient(135deg,#7C3AED,#1E3A8A);
}

</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/funcionalidades.blade.php ENDPATH**/ ?>