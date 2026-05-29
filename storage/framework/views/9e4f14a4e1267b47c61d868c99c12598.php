

<?php $__env->startSection('content'); ?>

<div class="ai-page">

    <!-- BACKGROUND -->

    <div class="blur blur1"></div>
    <div class="blur blur2"></div>

    <!-- SIDEBAR -->

    <div class="sidebar-ai">

        <div>

            <div class="logo-ai">
                🧠
            </div>

            <h2 class="logo-title">
                ConectaIA
            </h2>

            <p class="logo-subtitle">
                Assistente Inteligente
            </p>

        </div>

        <div class="menu-ai">

            <a href="/home">
                🏠 Home
            </a>

            <a href="/dashboard">
                📊 Dashboard
            </a>

            <a href="/controle-emocional">
                😊 Emoções
            </a>

            <a href="/assistente" class="active-ai">
                🤖 Assistente IA
            </a>

        </div>

    </div>

    <!-- CHAT -->

    <div class="chat-container">

        <!-- TOP -->

        <div class="chat-top">

            <div>

                <h1>
                    Assistente IA
                </h1>

                <p>
                    Tire dúvidas e converse com a inteligência artificial.
                </p>

            </div>

            <div class="status-ai">
                ● Online
            </div>

        </div>

        <!-- CHAT AREA -->

        <div class="chat-box" id="chatBox">

            <div class="message-ai">

                <div class="bot-avatar">
                    🤖
                </div>

                <div class="message-content bot-message">

                    Olá! 👋<br><br>

                    Eu sou a ConectaIA.<br>
                    Posso ajudar com estudos,
                    produtividade e saúde emocional.

                </div>

            </div>

        </div>

        <!-- INPUT -->

        <div class="chat-input-area">

            <input type="text"
                   id="userInput"
                   placeholder="Digite sua mensagem...">

            <button onclick="sendMessage()">
                Enviar
            </button>

        </div>

    </div>

</div>

<style>

body{
    margin:0;
    font-family:'Poppins',sans-serif;
    overflow-x:hidden;
    overflow-y:auto;
    background:#020617;
}

.ai-page{
    width:100%;
    min-height:100vh;
    display:flex;
    background:
    linear-gradient(135deg,#020617,#0F172A,#1E3A8A,#7C3AED);
    position:relative;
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
    top:-100px;
    left:-100px;
    opacity:0.3;
}

.blur2{
    width:350px;
    height:350px;
    background:#7C3AED;
    bottom:-100px;
    right:-100px;
    opacity:0.3;
}

.sidebar-ai{
    width:280px;
    min-height:100vh;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    border-right:1px solid rgba(255,255,255,0.08);
    padding:35px;
    position:relative;
    z-index:2;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.logo-ai{
    width:90px;
    height:90px;
    border-radius:30px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:40px;
    margin-bottom:20px;
}

.logo-title{
    color:white;
    font-size:32px;
    font-weight:800;
}

.logo-subtitle{
    color:#CBD5E1;
}

.menu-ai{
    display:flex;
    flex-direction:column;
    gap:18px;
}

.menu-ai a{
    text-decoration:none;
    color:#CBD5E1;
    padding:18px;
    border-radius:18px;
    transition:0.3s;
    font-weight:600;
}

.menu-ai a:hover{
    background:rgba(255,255,255,0.08);
    color:white;
}

.active-ai{
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    color:white !important;
}

.chat-container{
    flex:1;
    padding:35px;
    position:relative;
    z-index:2;
    display:flex;
    flex-direction:column;
}

.chat-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.chat-top h1{
    color:white;
    font-size:42px;
    font-weight:800;
}

.chat-top p{
    color:#CBD5E1;
}

.status-ai{
    background:rgba(34,197,94,0.2);
    color:#22C55E;
    padding:12px 22px;
    border-radius:30px;
    font-weight:600;
}

.chat-box{
    flex:1;
    overflow-y:auto;
    padding-right:10px;
    max-height:calc(100vh - 190px);
}

.message-ai{
    display:flex;
    align-items:flex-start;
    gap:15px;
    margin-bottom:25px;
}

.bot-avatar{
    width:60px;
    height:60px;
    border-radius:20px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    color:white;
}

.message-content{
    max-width:700px;
    padding:22px;
    border-radius:25px;
    line-height:1.8;
    font-size:16px;
}

.bot-message{
    background:rgba(255,255,255,0.08);
    color:white;
    backdrop-filter:blur(10px);
}

.user-message{
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    color:white;
    margin-left:auto;
}

.chat-input-area{
    margin-top:25px;
    display:flex;
    gap:20px;
}

.chat-input-area input{
    flex:1;
    height:70px;
    border:none;
    border-radius:22px;
    background:rgba(255,255,255,0.08);
    color:white;
    padding-left:25px;
    font-size:16px;
    outline:none;
}

.chat-input-area input::placeholder{
    color:#CBD5E1;
}

.chat-input-area button{
    width:170px;
    border:none;
    border-radius:22px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    color:white;
    font-size:17px;
    font-weight:700;
    transition:0.3s;
}

.chat-input-area button:hover{
    transform:translateY(-3px);
}

@media(max-width:991px){

    .sidebar-ai{
        display:none;
    }

    .chat-container{
        padding:20px;
    }

    .chat-top{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .chat-top h1{
        font-size:30px;
    }

    .chat-input-area{
        flex-direction:column;
    }

    .chat-input-area button{
        width:100%;
        height:65px;
    }

}

</style>

<script>

function sendMessage(){

    let input = document.getElementById("userInput");

    let chatBox = document.getElementById("chatBox");

    let message = input.value;

    if(message.trim() === ""){
        return;
    }

    // MENSAGEM USUÁRIO

    let userDiv = document.createElement("div");

    userDiv.classList.add("message-ai");

    userDiv.innerHTML = `
    
        <div class="message-content user-message">
            ${message}
        </div>

    `;

    chatBox.appendChild(userDiv);

    // RESPOSTAS IA

    let response = "";

    if(message.toLowerCase().includes("oi")){

        response = "Olá 👋 Como posso ajudar você hoje?";

    }

    else if(message.toLowerCase().includes("estudo")){

        response = "📚 Tente estudar em blocos de 25 minutos para melhorar sua produtividade.";

    }

    else if(message.toLowerCase().includes("ansiedade")){

        response = "😊 Respire fundo e tente organizar suas tarefas aos poucos.";

    }

    else if(message.toLowerCase().includes("prova")){

        response = "🧠 Crie um cronograma e revise os conteúdos mais importantes.";

    }

    else{

        response = "🤖 Ainda estou aprendendo. Mas posso ajudar com estudos, produtividade e emoções.";

    }

    setTimeout(() => {

        let botDiv = document.createElement("div");

        botDiv.classList.add("message-ai");

        botDiv.innerHTML = `

            <div class="bot-avatar">
                🤖
            </div>

            <div class="message-content bot-message">
                ${response}
            </div>

        `;

        chatBox.appendChild(botDiv);

        chatBox.scrollTop = chatBox.scrollHeight;

    }, 800);

    input.value = "";

    chatBox.scrollTop = chatBox.scrollHeight;

}

</script>

<?php $__env->stopSection(); ?>




<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/assistente/ia.blade.php ENDPATH**/ ?>