

<?php $__env->startSection('content'); ?>

<div class="login-page">

    <!-- FUNDO -->

    <div class="blur blur1"></div>
    <div class="blur blur2"></div>

    <div class="container">

        <div class="row align-items-center min-vh-100">

            <!-- TEXTO -->

            <div class="col-lg-6">

                <div class="login-left">

                    <span class="login-badge">
                        CONECTAMENTE • LOGIN
                    </span>

                    <h1>
                        Bem-vindo
                        de volta.
                    </h1>

                    <p>
                        Entre na plataforma ConectaMente
                        e acompanhe sua produtividade,
                        emoções e desempenho estudantil.
                    </p>

                    <div class="info-cards">

                        <div class="info-box">

                            <h2>
                                +10K
                            </h2>

                            <span>
                                Usuários ativos
                            </span>

                        </div>

                        <div class="info-box">

                            <h2>
                                24h
                            </h2>

                            <span>
                                Assistente IA
                            </span>

                        </div>

                    </div>

                </div>

            </div>

            <!-- LOGIN -->

            <div class="col-lg-6">

                <div class="login-card">

                    <!-- LOGO -->

                    <img src="https://cdn-icons-png.flaticon.com/512/4712/4712109.png"
                         class="logo-login"
                         alt="Logo da plataforma ConectaMente">

                    <h2>
                        Entrar
                    </h2>

                    <p>
                        Faça login para acessar o sistema.
                    </p>

                    <!-- FORM -->

                    <form action="/home"
                          method="GET">

                        <!-- EMAIL -->

                        <div class="mb-4">

                            <label for="email"
                                   class="form-label">

                                Email

                            </label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control input-login"
                                   placeholder="Digite seu email"
                                   required
                                   aria-required="true">

                        </div>

                        <!-- SENHA -->

                        <div class="mb-4">

                            <label for="senha"
                                   class="form-label">

                                Senha

                            </label>

                            <input type="password"
                                   id="senha"
                                   name="senha"
                                   class="form-control input-login"
                                   placeholder="Digite sua senha"
                                   required
                                   aria-required="true">

                        </div>

                        <!-- LINKS -->

                        <div class="links-login">

                            <a href="/forgot">
                                Esqueceu a senha?
                            </a>

                            <a href="/register">
                                Criar conta
                            </a>

                        </div>

                        <!-- BOTÃO FORM -->

                        <button type="submit"
                                class="btn-login"
                                aria-label="Entrar na plataforma">

                            Entrar Agora

                        </button>

                    </form>

                    <!-- BOTÃO JS -->

                    <button onclick="mostrarMensagem()"
                            class="btn-teste"
                            aria-label="Testar botão JavaScript">

                        Testar Botão

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- CSS -->

<style>

body{
    background:#020617;
    overflow-x:hidden;
}

/* FUNDO */

.login-page{
    min-height:100vh;
    position:relative;
    overflow:hidden;
    background:
    linear-gradient(135deg,#020617,#0F172A,#1E3A8A,#7C3AED);
}

.blur{
    position:absolute;
    border-radius:50%;
    filter:blur(120px);
}

.blur1{
    width:350px;
    height:350px;
    background:#2563EB;
    top:-120px;
    left:-120px;
    opacity:0.3;
}

.blur2{
    width:350px;
    height:350px;
    background:#7C3AED;
    bottom:-120px;
    right:-120px;
    opacity:0.3;
}

/* TEXTO */

.login-left{
    color:white;
}

.login-badge{
    display:inline-block;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.15);
    padding:14px 24px;
    border-radius:50px;
    font-size:14px;
    font-weight:bold;
}

.login-left h1{
    font-size:76px;
    font-weight:900;
    line-height:1.1;
    margin-top:30px;
}

.login-left p{
    color:#CBD5E1;
    font-size:20px;
    line-height:1.8;
    margin-top:25px;
}

.info-cards{
    display:flex;
    gap:20px;
    margin-top:40px;
}

.info-box{
    background:rgba(255,255,255,0.08);
    border-radius:25px;
    padding:25px;
    width:180px;
}

.info-box h2{
    color:white;
    font-size:38px;
    font-weight:900;
}

.info-box span{
    color:#CBD5E1;
}

/* CARD LOGIN */

.login-card{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(20px);
    border-radius:40px;
    padding:45px;
    box-shadow:0 20px 60px rgba(0,0,0,0.35);
}

.logo-login{
    width:110px;
    margin-bottom:25px;
}

.login-card h2{
    color:white;
    font-size:48px;
    font-weight:900;
}

.login-card p{
    color:#CBD5E1;
    margin-bottom:30px;
}

/* INPUTS */

.form-label{
    color:white;
    font-weight:bold;
    margin-bottom:10px;
}

.input-login{
    height:60px;
    border:none;
    border-radius:18px;
    background:rgba(255,255,255,0.08);
    color:white;
    padding-left:20px;
}

.input-login::placeholder{
    color:#CBD5E1;
}

.input-login:focus{
    background:rgba(255,255,255,0.12);
    color:white;
    box-shadow:none;
}

/* LINKS */

.links-login{
    display:flex;
    justify-content:space-between;
    margin-bottom:25px;
}

.links-login a{
    color:#93C5FD;
    text-decoration:none;
    font-weight:600;
}

/* BOTÕES */

.btn-login{
    width:100%;
    height:60px;
    border:none;
    border-radius:18px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    color:white;
    font-size:18px;
    font-weight:bold;
    transition:0.3s;
}

.btn-login:hover{
    transform:translateY(-4px);
}

.btn-teste{
    width:100%;
    height:55px;
    margin-top:20px;
    border:none;
    border-radius:18px;
    background:rgba(255,255,255,0.08);
    color:white;
    font-weight:bold;
}

/* ACESSIBILIDADE */

button:focus,
a:focus,
input:focus{
    outline:3px solid #60A5FA;
    outline-offset:4px;
}

/* RESPONSIVO */

@media(max-width:991px){

    .login-left{
        text-align:center;
        margin-bottom:50px;
    }

    .login-left h1{
        font-size:52px;
    }

    .info-cards{
        justify-content:center;
        flex-wrap:wrap;
    }

}

@media(max-width:768px){

    .login-card{
        padding:25px;
    }

    .login-left h1{
        font-size:42px;
    }

    .links-login{
        flex-direction:column;
        gap:15px;
    }

}

</style>

<!-- JAVASCRIPT -->

<script>

function mostrarMensagem(){

    alert("Botão funcionando corretamente!");

}

</script>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/auth/login.blade.php ENDPATH**/ ?>