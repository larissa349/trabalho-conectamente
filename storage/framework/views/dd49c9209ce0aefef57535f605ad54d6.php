

<?php $__env->startSection('content'); ?>

<section class="about-hero py-5">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <span class="about-badge">
                    Sobre a Plataforma
                </span>

                <h1 class="display-4 fw-bold text-white mt-4">
                    Tecnologia e saúde mental
                    em uma única experiência.
                </h1>

                <p class="lead text-light mt-4">
                    O ConectaMente foi criado para transformar a forma
                    como estudantes lidam com emoções, produtividade
                    e bem-estar através da tecnologia.
                </p>

                <div class="d-flex gap-3 mt-4 flex-wrap">

                    <a href="/funcionalidades" class="btn btn-about">
                        Explorar Recursos
                    </a>

                    <a href="/contato" class="btn btn-outline-light">
                        Entrar em Contato
                    </a>

                </div>

            </div>

       <img src="<?php echo e(asset('images/conectamente.png')); ?>"
     class="logo-sobre"
     alt="Logo da empresa ConectaMente">

        </div>

        </div>

    </div>

</section>

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold about-title">
                Nossa Missão
            </h2>

            <p class="text-muted">
                Criar uma plataforma moderna para melhorar
                a vida emocional e acadêmica.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card about-card border-0 shadow-lg h-100">

                    <div class="card-body text-center">

                        <div class="about-icon">
                            🧠
                        </div>

                        <h4 class="fw-bold mt-4">
                            Saúde Mental
                        </h4>

                        <p class="text-muted">
                            Incentivamos equilíbrio emocional
                            e autocuidado diário.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card about-card border-0 shadow-lg h-100">

                    <div class="card-body text-center">

                        <div class="about-icon">
                            🚀
                        </div>

                        <h4 class="fw-bold mt-4">
                            Inovação
                        </h4>

                        <p class="text-muted">
                            Utilizamos tecnologia moderna
                            para criar experiências inteligentes.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card about-card border-0 shadow-lg h-100">

                    <div class="card-body text-center">

                        <div class="about-icon">
                            💙
                        </div>

                        <h4 class="fw-bold mt-4">
                            Conexão Humana
                        </h4>

                        <p class="text-muted">
                            Aproximamos pessoas através
                            da empatia e do cuidado.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<style>

.about-hero{
    min-height:90vh;
    background:
    linear-gradient(rgba(17,24,39,0.88),
    rgba(30,58,138,0.92)),
    url('https://trello.com/1/cards/6a074e5e2177a3f11cc0daf4/attachments/6a1050d0c200721792e10791/download/conectamente.png');
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
}

.about-badge{
    background:#7C3AED;
    color:white;
    padding:10px 20px;
    border-radius:50px;
    font-weight:600;
}

.btn-about{
    background:#7C3AED;
    color:white;
    padding:14px 30px;
    border-radius:14px;
    border:none;
    font-weight:600;
}

.btn-about:hover{
    background:#5B21B6;
    color:white;
}

.about-img{
    max-width:420px;
}

.about-title{
    color:#1E3A8A;
}

.about-card{
    border-radius:25px;
    transition:0.3s;
}

.about-card:hover{
    transform:translateY(-10px);
}

.about-icon{
    width:80px;
    height:80px;
    background:linear-gradient(135deg,#1E3A8A,#7C3AED);
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:35px;
    margin:auto;
}

</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/sobre.blade.php ENDPATH**/ ?>