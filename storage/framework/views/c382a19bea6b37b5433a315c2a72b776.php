

<?php $__env->startSection('content'); ?>

<div class="config-page">

    <!-- FUNDO -->

    <div class="blur blur1"></div>
    <div class="blur blur2"></div>

    <div class="container py-5">

        <!-- HEADER -->

        <div class="config-header text-center mb-5">

            <span class="config-badge">
                PAINEL DE PREFERÊNCIAS
            </span>

            <h1>
                Configurações
            </h1>

            <p>
                Personalize o ConectaMente do seu jeito.
            </p>

        </div>

        <div class="row g-4">

            <!-- TEMA -->

            <div class="col-lg-6">

                <div class="config-card">

                    <div class="config-icon">
                        🎨
                    </div>

                    <h2>
                        Tema do Sistema
                    </h2>

                    <p id="temaTexto">
                        Modo claro ativado.
                    </p>

                    <button onclick="alterarTema()"
                            class="config-btn"
                            aria-label="Alterar tema do sistema">

                        Alterar Tema

                    </button>

                </div>

            </div>

            <!-- NOTIFICAÇÕES -->

            <div class="col-lg-6">

                <div class="config-card">

                    <div class="config-icon">
                        🔔
                    </div>

                    <h2>
                        Notificações
                    </h2>

                    <p id="notificacaoTexto">
                        Notificações desativadas.
                    </p>

                    <button onclick="alterarNotificacoes()"
                            class="config-btn"
                            aria-label="Ativar ou desativar notificações">

                        Ativar Notificações

                    </button>

                </div>

            </div>

            <!-- PERFIL -->

            <div class="col-lg-6">

                <div class="config-card">

                    <div class="config-icon">
                        👤
                    </div>

                    <h2>
                        Perfil
                    </h2>

                    <p id="perfilTexto">
                        Usuário: Estudante ConectaMente
                    </p>

                    <button onclick="editarPerfil()"
                            class="config-btn"
                            aria-label="Editar perfil do usuário">

                        Editar Perfil

                    </button>

                </div>

            </div>

            <!-- SEGURANÇA -->

            <div class="col-lg-6">

                <div class="config-card">

                    <div class="config-icon">
                        🔒
                    </div>

                    <h2>
                        Segurança
                    </h2>

                    <p id="segurancaTexto">
                        Verificação de segurança desativada.
                    </p>

                    <button onclick="alterarSeguranca()"
                            class="config-btn"
                            aria-label="Ativar ou desativar segurança">

                        Ativar Segurança

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<style>

body{
    background:#020617;
    overflow-x:hidden;
}

/* FUNDO */

.config-page{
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
    width:360px;
    height:360px;
    background:#2563EB;
    top:-120px;
    left:-120px;
    opacity:0.3;
}

.blur2{
    width:360px;
    height:360px;
    background:#7C3AED;
    bottom:-120px;
    right:-120px;
    opacity:0.3;
}

/* HEADER */

.config-header{
    position:relative;
    z-index:2;
    color:white;
}

.config-badge{
    display:inline-block;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.15);
    padding:14px 24px;
    border-radius:50px;
    font-size:14px;
    font-weight:bold;
    letter-spacing:1px;
}

.config-header h1{
    font-size:64px;
    font-weight:900;
    margin-top:25px;
}

.config-header p{
    color:#CBD5E1;
    font-size:20px;
    margin-top:15px;
}

/* CARDS */

.config-card{
    position:relative;
    z-index:2;
    height:100%;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(20px);
    border-radius:40px;
    padding:40px;
    box-shadow:0 20px 60px rgba(0,0,0,0.35);
    transition:0.3s;
}

.config-card:hover{
    transform:translateY(-8px);
}

.config-icon{
    width:95px;
    height:95px;
    border-radius:30px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:42px;
    margin-bottom:25px;
    box-shadow:0 15px 35px rgba(124,58,237,0.35);
}

.config-card h2{
    color:white;
    font-size:34px;
    font-weight:900;
}

.config-card p{
    color:#CBD5E1;
    font-size:17px;
    line-height:1.8;
    margin-top:15px;
    margin-bottom:30px;
}

/* BOTÕES */

.config-btn{
    width:100%;
    min-height:60px;
    border:none;
    border-radius:20px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    color:white;
    font-size:17px;
    font-weight:800;
    transition:0.3s;
}

.config-btn:hover{
    transform:translateY(-4px);
    box-shadow:0 15px 35px rgba(124,58,237,0.35);
}

/* ACESSIBILIDADE */

button:focus,
a:focus{
    outline:3px solid #60A5FA;
    outline-offset:4px;
}

/* MODO ESCURO */

.dark-mode .config-page{
    background:
    linear-gradient(135deg,#020617,#111827,#1E1B4B) !important;
}

.dark-mode .config-card{
    background:rgba(17,24,39,0.9) !important;
}

.dark-mode .config-card h2{
    color:#60A5FA !important;
}

/* RESPONSIVO */

@media(max-width:991px){

    .config-header h1{
        font-size:46px;
    }

    .config-card{
        padding:30px;
    }

}

@media(max-width:768px){

    .config-header h1{
        font-size:40px;
    }

    .config-header p{
        font-size:16px;
    }

}

</style>

<script>

/* TEMA */

function alterarTema(){

    document.body.classList.toggle('dark-mode');

    if(document.body.classList.contains('dark-mode')){

        localStorage.setItem('tema', 'escuro');

        document.getElementById('temaTexto').innerText =
            'Modo escuro ativado.';

    }else{

        localStorage.setItem('tema', 'claro');

        document.getElementById('temaTexto').innerText =
            'Modo claro ativado.';

    }

}

/* NOTIFICAÇÕES */

function alterarNotificacoes(){

    let status = localStorage.getItem('notificacoes');

    if(status === 'ativas'){

        localStorage.setItem('notificacoes', 'desativadas');

        document.getElementById('notificacaoTexto').innerText =
            'Notificações desativadas.';

        alert('Notificações desativadas!');

    }else{

        localStorage.setItem('notificacoes', 'ativas');

        document.getElementById('notificacaoTexto').innerText =
            'Notificações ativadas para lembretes e avisos.';

        alert('Notificações ativadas!');

    }

}

/* PERFIL */

function editarPerfil(){

    let nome = prompt('Digite seu nome:');

    if(nome === null || nome.trim() === ''){
        return;
    }

    localStorage.setItem('nomePerfil', nome);

    document.getElementById('perfilTexto').innerText =
        'Usuário: ' + nome;

    alert('Perfil atualizado com sucesso!');

}

/* SEGURANÇA */

function alterarSeguranca(){

    let status = localStorage.getItem('seguranca');

    if(status === 'ativa'){

        localStorage.setItem('seguranca', 'desativada');

        document.getElementById('segurancaTexto').innerText =
            'Verificação de segurança desativada.';

        alert('Segurança desativada!');

    }else{

        localStorage.setItem('seguranca', 'ativa');

        document.getElementById('segurancaTexto').innerText =
            'Verificação de segurança ativada.';

        alert('Segurança ativada!');

    }

}

/* CARREGAR CONFIGURAÇÕES */

window.onload = function(){

    let tema = localStorage.getItem('tema');

    if(tema === 'escuro'){

        document.body.classList.add('dark-mode');

        document.getElementById('temaTexto').innerText =
            'Modo escuro ativado.';

    }

    let notificacoes = localStorage.getItem('notificacoes');

    if(notificacoes === 'ativas'){

        document.getElementById('notificacaoTexto').innerText =
            'Notificações ativadas para lembretes e avisos.';

    }

    let nome = localStorage.getItem('nomePerfil');

    if(nome){

        document.getElementById('perfilTexto').innerText =
            'Usuário: ' + nome;

    }

    let seguranca = localStorage.getItem('seguranca');

    if(seguranca === 'ativa'){

        document.getElementById('segurancaTexto').innerText =
            'Verificação de segurança ativada.';

    }

}

</script>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/configuracoes.blade.php ENDPATH**/ ?>