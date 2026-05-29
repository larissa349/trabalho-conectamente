

<?php $__env->startSection('content'); ?>

<!-- HERO CONTATO -->
<section class="contact-hero py-5">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <span class="contact-badge">
                    Fale Conosco
                </span>

                <h1 class="display-4 fw-bold text-white mt-4">
                    Vamos transformar a
                    <span class="text-info">
                        saúde mental
                    </span>
                    com tecnologia.
                </h1>

                <p class="lead text-light mt-4">
                    Entre em contato com a equipe ConectaMente e descubra
                    como nossa plataforma pode ajudar estudantes,
                    empresas e instituições.
                </p>

                <div class="contact-info mt-5">

                    <div class="info-box">
                        <div class="info-icon">
                            📧
                        </div>

                        <div>
                            <h5>Email</h5>
                            <p>contato@conectamente.com</p>
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-icon">
                            📱
                        </div>

                        <div>
                            <h5>Telefone</h5>
                            <p>(11) 99999-9999</p>
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-icon">
                            📍
                        </div>

                        <div>
                            <h5>Localização</h5>
                            <p>São Paulo - Brasil</p>
                        </div>
                    </div>

                </div>

            </div>

            <div class="col-lg-6 mt-5 mt-lg-0">

                <div class="contact-card shadow-lg">

                    <h2 class="fw-bold mb-4 text-center">
                        Nosso Contato
                    </h2>

                    <form>

                        <div class="mb-3">
                            <label class="form-label">
                                Nome Completo
                            </label>

                            <input type="text"
                                   class="form-control contact-input"
                                   placeholder="Digite seu nome">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                   class="form-control contact-input"
                                   placeholder="Digite seu email">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Assunto
                            </label>

                            <input type="text"
                                   class="form-control contact-input"
                                   placeholder="Digite o assunto">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Mensagem
                            </label>

                            <textarea class="form-control contact-input textarea-contact"
                                      rows="5"
                                      placeholder="Digite sua mensagem"></textarea>
                        </div>

                        <button type="submit" class="btn btn-contact w-100">
                            Enviar Mensagem
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- CARDS -->
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold section-title">
                Por que entrar em contato?
            </h2>

            <p class="text-muted">
                Nossa equipe está pronta para ajudar você.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card contact-feature border-0 shadow-lg h-100">

                    <div class="card-body text-center">

                        <div class="feature-icon">
                            🚀
                        </div>

                        <h4 class="fw-bold mt-3">
                            Suporte Rápido
                        </h4>

                        <p class="text-muted">
                            Atendimento ágil para resolver dúvidas
                            e oferecer suporte completo.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card contact-feature border-0 shadow-lg h-100">

                    <div class="card-body text-center">

                        <div class="feature-icon">
                            🧠
                        </div>

                        <h4 class="fw-bold mt-3">
                            Tecnologia Inteligente
                        </h4>

                        <p class="text-muted">
                            Soluções modernas voltadas para
                            saúde mental e produtividade.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card contact-feature border-0 shadow-lg h-100">

                    <div class="card-body text-center">

                        <div class="feature-icon">
                            💙
                        </div>

                        <h4 class="fw-bold mt-3">
                            Atendimento Humanizado
                        </h4>

                        <p class="text-muted">
                            Conexão real entre tecnologia,
                            pessoas e bem-estar emocional.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<style>

.contact-hero{
    min-height:100vh;
    background:
    linear-gradient(rgba(17,24,39,0.88),
    rgba(30,58,138,0.92)),
    url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1600');
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
}

.contact-badge{
    background:#7C3AED;
    color:white;
    padding:10px 22px;
    border-radius:50px;
    font-weight:600;
}

.contact-card{
    background:white;
    border-radius:30px;
    padding:40px;
}

.contact-input{
    height:55px;
    border-radius:14px;
    border:none;
    background:#F3F4F6;
}

.textarea-contact{
    height:auto !important;
}

.btn-contact{
    background:#7C3AED;
    color:white;
    border:none;
    padding:14px;
    border-radius:14px;
    font-weight:600;
    transition:0.3s;
}

.btn-contact:hover{
    background:#5B21B6;
    transform:translateY(-2px);
    color:white;
}

.info-box{
    display:flex;
    align-items:center;
    gap:20px;
    margin-bottom:25px;
}

.info-icon{
    width:65px;
    height:65px;
    border-radius:18px;
    background:#7C3AED;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:28px;
}

.info-box h5{
    color:white;
    margin-bottom:5px;
}

.info-box p{
    color:#dbeafe;
    margin:0;
}

.section-title{
    color:#1E3A8A;
}

.contact-feature{
    border-radius:25px;
    transition:0.3s;
}

.contact-feature:hover{
    transform:translateY(-10px);
}

.feature-icon{
    width:80px;
    height:80px;
    border-radius:20px;
    background:linear-gradient(135deg,#1E3A8A,#7C3AED);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:35px;
    margin:auto;
}

</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/contato.blade.php ENDPATH**/ ?>