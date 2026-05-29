

<?php $__env->startSection('content'); ?>

<div class="home-page">

    <!-- FUNDO -->

    <div class="blur blur1"></div>
    <div class="blur blur2"></div>

    <!-- HERO -->

    <section class="hero-section">

        <div class="container">

            <div class="row align-items-center min-vh-100">

                <!-- TEXTO -->

                <div class="col-lg-6">

                    <div class="hero-content">

                        <span class="hero-badge">
                            TECNOLOGIA • SAÚDE MENTAL
                        </span>

                        <h1>
                            Transformando
                            emoções em
                            bem-estar.
                        </h1>

                        <p>
                            O ConectaMente ajuda estudantes
                            a organizarem suas rotinas,
                            emoções e produtividade
                            através da tecnologia.
                        </p>

                        <!-- BOTÕES -->

                        <div class="hero-buttons">

                            <!-- BOTÃO LINK -->

                            <a href="/funcionalidades"
                               class="btn hero-btn"
                               aria-label="Abrir página de funcionalidades">

                                Explorar Sistema

                            </a>

                            <!-- BOTÃO LINK -->

                            <a href="/sobre"
                               class="btn hero-btn-outline"
                               aria-label="Abrir página sobre o sistema">

                                Saiba Mais

                            </a>

                            <!-- BOTÃO JAVASCRIPT -->

                            <button onclick="mostrarMensagem()"
                                    class="btn hero-btn-js"
                                    aria-label="Mostrar mensagem do sistema">

                                Testar Botão

                            </button>

                        </div>

                    </div>

                </div>

                <!-- CARD -->

                <div class="col-lg-6">

                    <div class="hero-card">

                        <div class="hero-card-top">

                            <!-- IMAGEM COM ALT -->

                            <img src="https://cdn-icons-png.flaticon.com/512/4712/4712109.png"
                                 class="logo-card"
                                 alt="Logo da plataforma ConectaMente">

                            <div>

                                <h3>
                                    ConectaMente
                                </h3>

                                <p>
                                    Plataforma Inteligente
                                </p>

                            </div>

                        </div>

                        <!-- ESTATÍSTICAS -->

                        <div class="hero-stats">

                            <div class="stat-box">

                                <h2>
                                    +10K
                                </h2>

                                <span>
                                    Usuários
                                </span>

                            </div>

                            <div class="stat-box">

                                <h2>
                                    98%
                                </h2>

                                <span>
                                    Satisfação
                                </span>

                            </div>

                        </div>

                        <!-- CARDS -->

                        <div class="hero-mini-card">

                            <div class="mini-icon">
                                😊
                            </div>

                            <div>

                                <h4>
                                    Controle Emocional
                                </h4>

                                <p>
                                    Monitore emoções diariamente.
                                </p>

                            </div>

                        </div>

                        <div class="hero-mini-card">

                            <div class="mini-icon">
                                🤖
                            </div>

                            <div>

                                <h4>
                                    Assistente IA
                                </h4>

                                <p>
                                    Ajuda inteligente em tempo real.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

<!-- CSS -->

<style>

body{
    background:#020617;
    overflow-x:hidden;
}

/* FUNDO */

.home-page{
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

/* HERO */

.hero-section{
    position:relative;
    z-index:2;
    padding:40px 0;
}

.hero-content{
    color:white;
}

.hero-badge{
    display:inline-block;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.15);
    padding:14px 24px;
    border-radius:50px;
    font-size:14px;
    font-weight:bold;
    backdrop-filter:blur(12px);
}

.hero-content h1{
    font-size:78px;
    font-weight:900;
    line-height:1.1;
    margin-top:35px;
}

.hero-content p{
    color:#CBD5E1;
    font-size:20px;
    line-height:1.8;
    margin-top:25px;
    max-width:650px;
}

/* BOTÕES */

.hero-buttons{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    margin-top:40px;
}

.hero-btn,
.hero-btn-js{
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    border:none;
    color:white;
    padding:18px 38px;
    border-radius:18px;
    font-weight:bold;
    font-size:17px;
    transition:0.3s;
}

.hero-btn:hover,
.hero-btn-js:hover{
    transform:translateY(-4px);
    color:white;
}

.hero-btn-outline{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.12);
    color:white;
    padding:18px 38px;
    border-radius:18px;
    font-weight:bold;
    font-size:17px;
    backdrop-filter:blur(10px);
}

.hero-btn-outline:hover{
    background:rgba(255,255,255,0.12);
    color:white;
}

/* CARD */

.hero-card{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(20px);
    border-radius:40px;
    padding:40px;
    box-shadow:0 20px 60px rgba(0,0,0,0.35);
}

.hero-card-top{
    display:flex;
    align-items:center;
    gap:20px;
    margin-bottom:35px;
}

.logo-card{
    width:100px;
    height:100px;
    object-fit:cover;
}

.hero-card-top h3{
    color:white;
    font-size:34px;
    font-weight:800;
}

.hero-card-top p{
    color:#CBD5E1;
}

.hero-stats{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    margin-bottom:30px;
}

.stat-box{
    background:rgba(255,255,255,0.08);
    border-radius:28px;
    padding:25px;
    text-align:center;
}

.stat-box h2{
    color:white;
    font-size:42px;
    font-weight:900;
}

.stat-box span{
    color:#CBD5E1;
}

/* MINI CARDS */

.hero-mini-card{
    background:rgba(255,255,255,0.08);
    border-radius:28px;
    padding:24px;
    display:flex;
    align-items:center;
    gap:18px;
    margin-bottom:18px;
}

.mini-icon{
    width:70px;
    height:70px;
    border-radius:22px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:30px;
}

.hero-mini-card h4{
    color:white;
    font-weight:800;
    margin:0;
}

.hero-mini-card p{
    color:#CBD5E1;
    margin:5px 0 0 0;
}

/* ACESSIBILIDADE */

button:focus,
a:focus{
    outline:3px solid #60A5FA;
    outline-offset:4px;
}

/* RESPONSIVO */

@media(max-width:991px){

    .hero-content{
        text-align:center;
        margin-bottom:50px;
    }

    .hero-content h1{
        font-size:52px;
    }

    .hero-content p{
        font-size:18px;
    }

    .hero-buttons{
        flex-direction:column;
    }

    .hero-btn,
    .hero-btn-outline,
    .hero-btn-js{
        width:100%;
    }

}

@media(max-width:768px){

    .hero-content h1{
        font-size:42px;
    }

    .hero-card{
        padding:25px;
    }

    .hero-stats{
        grid-template-columns:1fr;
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/home.blade.php ENDPATH**/ ?>