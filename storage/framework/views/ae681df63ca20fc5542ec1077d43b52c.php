

<?php $__env->startSection('content'); ?>

<div class="register-page">

    <!-- BACKGROUND -->

    <div class="bg-circle circle1"></div>
    <div class="bg-circle circle2"></div>
    <div class="bg-circle circle3"></div>

    <div class="container-fluid">

        <div class="row min-vh-100">

            <!-- LEFT SIDE -->

            <div class="col-lg-6 d-none d-lg-flex register-left">

                <div class="left-content">

                    <span class="badge-auth">
                        INOVAÇÃO • CONECTAMENTE
                    </span>

                    <h1>
                        Crie sua conta
                        e transforme sua
                        rotina estudantil.
                    </h1>

                    <p>
                        Organize tarefas, acompanhe emoções,
                        melhore sua produtividade e tenha uma
                        experiência moderna com tecnologia.
                    </p>

                    <div class="features-grid">

                        <div class="feature-card">

                            <div class="feature-icon">
                                📚
                            </div>

                            <h5>
                                Organização
                            </h5>

                            <span>
                                Planeje provas, estudos e tarefas.
                            </span>

                        </div>

                        <div class="feature-card">

                            <div class="feature-icon">
                                😊
                            </div>

                            <h5>
                                Bem-estar
                            </h5>

                            <span>
                                Controle emocional inteligente.
                            </span>

                        </div>

                        <div class="feature-card">

                            <div class="feature-icon">
                                🚀
                            </div>

                            <h5>
                                Produtividade
                            </h5>

                            <span>
                                Evolua sua rotina diariamente.
                            </span>

                        </div>

                        <div class="feature-card">

                            <div class="feature-icon">
                                🧠
                            </div>

                            <h5>
                                IA Moderna
                            </h5>

                            <span>
                                Tecnologia inovadora integrada.
                            </span>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->

            <div class="col-lg-6 d-flex align-items-center justify-content-center">

                <div class="register-card">

                    <div class="text-center mb-5">

                        <div class="logo-auth">
                            ✨
                        </div>

                        <h1 class="title-auth">
                            Criar Conta
                        </h1>

                        <p class="subtitle-auth">
                            Faça parte do ConectaMente agora mesmo.
                        </p>

                    </div>

                    <form>

                        <div class="row">

                            <div class="col-md-6 mb-4">

                                <label>
                                    Nome
                                </label>

                                <input type="text"
                                       class="form-control auth-input"
                                       placeholder="Seu nome">

                            </div>

                            <div class="col-md-6 mb-4">

                                <label>
                                    Sobrenome
                                </label>

                                <input type="text"
                                       class="form-control auth-input"
                                       placeholder="Sobrenome">

                            </div>

                        </div>

                        <div class="mb-4">

                            <label>
                                Email
                            </label>

                            <input type="email"
                                   class="form-control auth-input"
                                   placeholder="Digite seu email">

                        </div>

                        <div class="mb-4">

                            <label>
                                Senha
                            </label>

                            <input type="password"
                                   class="form-control auth-input"
                                   placeholder="Crie uma senha">

                        </div>

                        <div class="mb-4">

                            <label>
                                Confirmar Senha
                            </label>

                            <input type="password"
                                   class="form-control auth-input"
                                   placeholder="Repita sua senha">

                        </div>

                        <button class="btn auth-btn w-100">
                            Criar Conta
                        </button>

                    </form>

                    <div class="bottom-auth">

                        <span>
                            Já possui conta?
                        </span>

                        <a href="/login">
                            Entrar
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<style>

body{
    margin:0;
    overflow-x:hidden;
    font-family:'Poppins',sans-serif;
}

.register-page{
    min-height:100vh;
    background:
    linear-gradient(135deg,#020617,#0F172A,#1E3A8A,#7C3AED);
    position:relative;
    overflow:hidden;
}

.bg-circle{
    position:absolute;
    border-radius:50%;
    filter:blur(120px);
}

.circle1{
    width:420px;
    height:420px;
    background:#60A5FA;
    top:-120px;
    left:-120px;
    opacity:0.3;
}

.circle2{
    width:380px;
    height:380px;
    background:#7C3AED;
    bottom:-120px;
    right:-120px;
    opacity:0.3;
}

.circle3{
    width:260px;
    height:260px;
    background:#2563EB;
    top:40%;
    left:45%;
    opacity:0.15;
}

.register-left{
    padding:90px;
    position:relative;
    z-index:2;
}

.left-content{
    color:white;
    max-width:650px;
}

.badge-auth{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.15);
    padding:14px 25px;
    border-radius:50px;
    font-size:13px;
    letter-spacing:1px;
}

.left-content h1{
    font-size:72px;
    font-weight:900;
    line-height:1.1;
    margin-top:35px;
}

.left-content p{
    color:#CBD5E1;
    font-size:20px;
    line-height:1.8;
    margin-top:25px;
    margin-bottom:45px;
}

.features-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.feature-card{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    border-radius:30px;
    padding:28px;
    transition:0.3s;
}

.feature-card:hover{
    transform:translateY(-6px);
}

.feature-icon{
    width:75px;
    height:75px;
    border-radius:24px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
    margin-bottom:20px;
}

.feature-card h5{
    color:white;
    font-size:22px;
    font-weight:700;
}

.feature-card span{
    color:#CBD5E1;
    line-height:1.7;
}

.register-card{
    width:100%;
    max-width:560px;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(20px);
    border-radius:40px;
    padding:55px;
    position:relative;
    z-index:2;
    box-shadow:0 20px 60px rgba(0,0,0,0.45);
}

.logo-auth{
    width:130px;
    height:130px;
    border-radius:40px;
    background:
    linear-gradient(135deg,#60A5FA,#7C3AED);
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    color:white;
    font-size:60px;
    box-shadow:0 20px 40px rgba(124,58,237,0.4);
}

.title-auth{
    color:white;
    font-size:55px;
    font-weight:800;
    margin-top:30px;
}

.subtitle-auth{
    color:#CBD5E1;
    font-size:18px;
}

label{
    color:white;
    font-weight:600;
    margin-bottom:12px;
}

.auth-input{
    height:65px;
    border:none;
    border-radius:20px;
    background:rgba(255,255,255,0.08);
    color:white;
    padding-left:22px;
    font-size:16px;
}

.auth-input::placeholder{
    color:#CBD5E1;
}

.auth-input:focus{
    background:rgba(255,255,255,0.12);
    color:white;
    border:1px solid #60A5FA;
    box-shadow:none;
}

.auth-btn{
    height:65px;
    border:none;
    border-radius:20px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    color:white;
    font-size:18px;
    font-weight:700;
    transition:0.3s;
}

.auth-btn:hover{
    transform:translateY(-4px);
    color:white;
    box-shadow:0 15px 35px rgba(124,58,237,0.4);
}

.bottom-auth{
    text-align:center;
    margin-top:30px;
    color:#CBD5E1;
}

.bottom-auth a{
    color:#60A5FA;
    text-decoration:none;
    font-weight:bold;
    margin-left:8px;
}

@media(max-width:991px){

    .register-card{
        margin:30px;
        padding:35px;
    }

    .title-auth{
        font-size:42px;
    }

    .features-grid{
        grid-template-columns:1fr;
    }

}

</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/auth/register.blade.php ENDPATH**/ ?>