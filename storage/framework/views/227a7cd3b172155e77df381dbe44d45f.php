

<?php $__env->startSection('content'); ?>

<div class="forgot-page">

    <!-- BACKGROUND -->

    <div class="bg-circle circle1"></div>
    <div class="bg-circle circle2"></div>
    <div class="bg-circle circle3"></div>

    <div class="container-fluid">

        <div class="row min-vh-100">

            <!-- LEFT SIDE -->

            <div class="col-lg-6 d-none d-lg-flex forgot-left">

                <div class="left-content">

                    <span class="badge-auth">
                        SEGURANÇA • CONECTAMENTE
                    </span>

                    <h1>
                        Sua conta
                        protegida
                        com tecnologia.
                    </h1>

                    <p>
                        Recuperação rápida, segura e moderna
                        para que você continue conectado
                        à sua rotina estudantil.
                    </p>

                    <div class="security-cards">

                        <div class="security-card">

                            <div class="icon-security">
                                🔒
                            </div>

                            <div>
                                <h5>Segurança Avançada</h5>
                                <span>
                                    Proteção completa dos dados.
                                </span>
                            </div>

                        </div>

                        <div class="security-card">

                            <div class="icon-security">
                                ⚡
                            </div>

                            <div>
                                <h5>Recuperação Rápida</h5>
                                <span>
                                    Processo simples e instantâneo.
                                </span>
                            </div>

                        </div>

                        <div class="security-card">

                            <div class="icon-security">
                                🧠
                            </div>

                            <div>
                                <h5>Suporte Inteligente</h5>
                                <span>
                                    Plataforma moderna e intuitiva.
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->

            <div class="col-lg-6 d-flex align-items-center justify-content-center">

                <div class="forgot-card">

                    <div class="text-center mb-5">

                        <div class="logo-auth">
                            🔑
                        </div>

                        <h1 class="title-auth">
                            Recuperar Senha
                        </h1>

                        <p class="subtitle-auth">
                            Digite seu email para redefinir sua senha.
                        </p>

                    </div>

                    <form>

                        <div class="mb-4">

                            <label>Email</label>

                            <input type="email"
                                   class="form-control auth-input"
                                   placeholder="Digite seu email">

                        </div>

                        <button class="btn auth-btn w-100">
                            Enviar Recuperação
                        </button>

                    </form>

                    <div class="bottom-auth">

                        <a href="/login">
                            ← Voltar para login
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

.forgot-page{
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
    width:400px;
    height:400px;
    background:#60A5FA;
    top:-120px;
    left:-120px;
    opacity:0.3;
}

.circle2{
    width:350px;
    height:350px;
    background:#7C3AED;
    bottom:-100px;
    right:-100px;
    opacity:0.3;
}

.circle3{
    width:250px;
    height:250px;
    background:#2563EB;
    top:40%;
    left:45%;
    opacity:0.15;
}

.forgot-left{
    padding:90px;
    position:relative;
    z-index:2;
}

.left-content{
    color:white;
    max-width:600px;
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
    margin-bottom:50px;
}

.security-cards{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.security-card{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    border-radius:28px;
    padding:22px;
    display:flex;
    align-items:center;
    gap:20px;
}

.icon-security{
    width:75px;
    height:75px;
    border-radius:24px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
}

.security-card h5{
    color:white;
    margin:0;
    font-weight:700;
}

.security-card span{
    color:#CBD5E1;
}

.forgot-card{
    width:100%;
    max-width:520px;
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
    font-size:52px;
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
}

.bottom-auth a{
    color:#60A5FA;
    text-decoration:none;
    font-weight:bold;
}

@media(max-width:991px){

    .forgot-card{
        margin:30px;
        padding:35px;
    }

    .title-auth{
        font-size:40px;
    }

}

</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/auth/forgot.blade.php ENDPATH**/ ?>