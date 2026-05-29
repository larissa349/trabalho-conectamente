

<?php $__env->startSection('content'); ?>

<div class="emocional-page">

    <!-- BACKGROUND -->

    <div class="blur blur1"></div>
    <div class="blur blur2"></div>

    <div class="container py-5">

        <!-- HEADER -->

        <div class="emocional-header text-center mb-5">

            <span class="emocional-badge">
                SAÚDE EMOCIONAL
            </span>

            <h1>
                Controle Emocional
            </h1>

            <p>
                Registre como você está se sentindo hoje e acompanhe sua evolução.
            </p>

        </div>

        <div class="row g-4">

            <!-- REGISTRO -->

            <div class="col-lg-5">

                <div class="emocional-card">

                    <div class="card-icon">
                        😊
                    </div>

                    <h2>
                        Como você está hoje?
                    </h2>

                    <p>
                        Escolha uma emoção e escreva uma observação.
                    </p>

                    <div class="mood-options">

                        <button onclick="selectMood('Muito feliz', '😄')" class="mood-btn">
                            😄
                            <span>Muito feliz</span>
                        </button>

                        <button onclick="selectMood('Bem', '😊')" class="mood-btn">
                            😊
                            <span>Bem</span>
                        </button>

                        <button onclick="selectMood('Neutro', '😐')" class="mood-btn">
                            😐
                            <span>Neutro</span>
                        </button>

                        <button onclick="selectMood('Ansioso', '😟')" class="mood-btn">
                            😟
                            <span>Ansioso</span>
                        </button>

                        <button onclick="selectMood('Triste', '😔')" class="mood-btn">
                            😔
                            <span>Triste</span>
                        </button>

                    </div>

                    <div class="selected-box" id="selectedMood">
                        Nenhuma emoção selecionada.
                    </div>

                    <textarea id="noteInput"
                              class="emotion-textarea"
                              placeholder="Escreva uma observação sobre seu dia..."></textarea>

                    <button onclick="saveEmotion()" class="save-btn">
                        Salvar Registro
                    </button>

                </div>

            </div>

            <!-- DASHBOARD -->

            <div class="col-lg-7">

                <div class="dashboard-card">

                    <div class="dashboard-top">

                        <div>

                            <h2>
                                Resumo Emocional
                            </h2>

                            <p>
                                Acompanhe seus últimos registros.
                            </p>

                        </div>

                        <div class="status-emocional">
                            ● Ativo
                        </div>

                    </div>

                    <div class="stats-grid">

                        <div class="stat-box">
                            <h3 id="totalRegistros">
                                0
                            </h3>

                            <span>
                                Registros
                            </span>
                        </div>

                        <div class="stat-box">
                            <h3 id="ultimaEmocao">
                                --
                            </h3>

                            <span>
                                Última emoção
                            </span>
                        </div>

                        <div class="stat-box">
                            <h3>
                                100%
                            </h3>

                            <span>
                                Privacidade
                            </span>
                        </div>

                    </div>

                    <div class="history-box">

                        <h3>
                            Histórico
                        </h3>

                        <div id="historyList">

                            <div class="empty-history">
                                Nenhum registro ainda.
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<style>

body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#020617;
    overflow-x:hidden;
}

.emocional-page{
    min-height:100vh;
    position:relative;
    background:
    linear-gradient(135deg,#020617,#0F172A,#1E3A8A,#7C3AED);
    overflow:hidden;
}

.blur{
    position:absolute;
    border-radius:50%;
    filter:blur(120px);
}

.blur1{
    width:380px;
    height:380px;
    background:#60A5FA;
    top:-120px;
    left:-120px;
    opacity:0.28;
}

.blur2{
    width:380px;
    height:380px;
    background:#7C3AED;
    bottom:-120px;
    right:-120px;
    opacity:0.28;
}

.emocional-header{
    position:relative;
    z-index:2;
    color:white;
}

.emocional-badge{
    display:inline-block;
    background:rgba(255,255,255,0.1);
    border:1px solid rgba(255,255,255,0.15);
    padding:12px 25px;
    border-radius:50px;
    font-size:14px;
    font-weight:bold;
    letter-spacing:1px;
    backdrop-filter:blur(12px);
}

.emocional-header h1{
    font-size:60px;
    font-weight:900;
    margin-top:25px;
}

.emocional-header p{
    color:#CBD5E1;
    font-size:20px;
    margin-top:15px;
}

.emocional-card,
.dashboard-card{
    position:relative;
    z-index:2;
    height:100%;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(20px);
    border-radius:40px;
    padding:40px;
    box-shadow:0 20px 60px rgba(0,0,0,0.35);
}

.card-icon{
    width:100px;
    height:100px;
    border-radius:32px;
    background:
    linear-gradient(135deg,#60A5FA,#7C3AED);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:48px;
    margin-bottom:25px;
    box-shadow:0 15px 35px rgba(124,58,237,0.35);
}

.emocional-card h2,
.dashboard-card h2{
    color:white;
    font-size:36px;
    font-weight:800;
}

.emocional-card p,
.dashboard-card p{
    color:#CBD5E1;
    line-height:1.7;
}

.mood-options{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
    margin-top:30px;
}

.mood-btn{
    border:none;
    border-radius:24px;
    padding:20px;
    background:rgba(255,255,255,0.08);
    color:white;
    font-size:28px;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:10px;
    transition:0.3s;
    cursor:pointer;
}

.mood-btn span{
    font-size:14px;
    font-weight:600;
    color:#CBD5E1;
}

.mood-btn:hover,
.mood-btn.active{
    transform:translateY(-5px);
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
}

.selected-box{
    margin-top:25px;
    background:rgba(96,165,250,0.12);
    border:1px solid rgba(96,165,250,0.25);
    color:white;
    padding:18px;
    border-radius:20px;
    font-weight:600;
}

.emotion-textarea{
    width:100%;
    min-height:130px;
    margin-top:20px;
    border:none;
    border-radius:24px;
    background:rgba(255,255,255,0.08);
    color:white;
    padding:20px;
    resize:none;
    outline:none;
}

.emotion-textarea::placeholder{
    color:#CBD5E1;
}

.save-btn{
    width:100%;
    height:65px;
    margin-top:20px;
    border:none;
    border-radius:22px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    color:white;
    font-size:18px;
    font-weight:800;
    transition:0.3s;
}

.save-btn:hover{
    transform:translateY(-4px);
    box-shadow:0 15px 35px rgba(124,58,237,0.4);
}

.dashboard-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.status-emocional{
    background:rgba(34,197,94,0.2);
    color:#22C55E;
    padding:12px 22px;
    border-radius:30px;
    font-weight:700;
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-bottom:35px;
}

.stat-box{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:28px;
    padding:25px;
    text-align:center;
}

.stat-box h3{
    color:white;
    font-size:38px;
    font-weight:900;
}

.stat-box span{
    color:#CBD5E1;
    font-size:14px;
}

.history-box h3{
    color:white;
    font-size:28px;
    font-weight:800;
    margin-bottom:20px;
}

.history-item{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:24px;
    padding:22px;
    margin-bottom:15px;
    display:flex;
    gap:18px;
    align-items:flex-start;
}

.history-emoji{
    width:60px;
    height:60px;
    border-radius:20px;
    background:
    linear-gradient(135deg,#2563EB,#7C3AED);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
}

.history-content h4{
    color:white;
    font-weight:800;
    margin:0;
}

.history-content p{
    color:#CBD5E1;
    margin:8px 0 0 0;
}

.empty-history{
    color:#CBD5E1;
    background:rgba(255,255,255,0.06);
    padding:25px;
    border-radius:24px;
    text-align:center;
}

@media(max-width:991px){

    .emocional-header h1{
        font-size:42px;
    }

    .stats-grid{
        grid-template-columns:1fr;
    }

    .dashboard-top{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

}

</style>

<script>

let selectedMood = "";
let selectedEmoji = "";
let registros = [];

function selectMood(mood, emoji){

    selectedMood = mood;
    selectedEmoji = emoji;

    document.getElementById("selectedMood").innerHTML =
        emoji + " Emoção selecionada: " + mood;

    let buttons = document.querySelectorAll(".mood-btn");

    buttons.forEach(button => {
        button.classList.remove("active");
    });

    event.currentTarget.classList.add("active");

}

function saveEmotion(){

    let note = document.getElementById("noteInput").value;

    if(selectedMood === ""){
        alert("Escolha uma emoção antes de salvar.");
        return;
    }

    let registro = {
        mood: selectedMood,
        emoji: selectedEmoji,
        note: note || "Sem observação.",
        date: new Date().toLocaleDateString("pt-BR")
    };

    registros.unshift(registro);

    updateHistory();

    document.getElementById("noteInput").value = "";

    alert("Registro emocional salvo com sucesso!");

}

function updateHistory(){

    let historyList = document.getElementById("historyList");

    historyList.innerHTML = "";

    registros.forEach(registro => {

        let item = document.createElement("div");

        item.classList.add("history-item");

        item.innerHTML = `

            <div class="history-emoji">
                ${registro.emoji}
            </div>

            <div class="history-content">
                <h4>${registro.mood}</h4>
                <p>${registro.note}</p>
                <p><strong>Data:</strong> ${registro.date}</p>
            </div>

        `;

        historyList.appendChild(item);

    });

    document.getElementById("totalRegistros").innerText = registros.length;

    document.getElementById("ultimaEmocao").innerText = registros[0].emoji;

}

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/controle-emocional.blade.php ENDPATH**/ ?>