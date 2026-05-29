<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="ConectaMente: plataforma de apoio emocional, produtividade e organização estudantil.">

    <title>ConectaMente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        *{
            box-sizing:border-box;
        }

        html{
            scroll-behavior:smooth;
        }

        body{
            margin:0;
            font-family:Arial, Helvetica, sans-serif;
            overflow-x:hidden;
            background:#020617;
        }

        /* NAVBAR */

        .navbar-sistema{
            width:100%;
            position:fixed;
            top:0;
            left:0;
            z-index:999;
            padding:20px 60px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            background:rgba(2,6,23,0.75);
            backdrop-filter:blur(18px);
            border-bottom:1px solid rgba(255,255,255,0.08);
        }

        .logo-navbar{
            color:white;
            font-size:28px;
            font-weight:800;
            text-decoration:none;
        }

        .menu-navbar{
            display:flex;
            align-items:center;
            gap:28px;
        }

        .menu-navbar a{
            color:#CBD5E1;
            text-decoration:none;
            font-weight:600;
            transition:0.3s;
            position:relative;
        }

        .menu-navbar a:hover,
        .menu-navbar a:focus{
            color:#60A5FA;
        }

        .menu-navbar a::after{
            content:'';
            position:absolute;
            left:0;
            bottom:-6px;
            width:0%;
            height:2px;
            background:#60A5FA;
            transition:0.3s;
        }

        .menu-navbar a:hover::after{
            width:100%;
        }

        /* ACESSIBILIDADE */

        img{
            max-width:100%;
            height:auto;
        }

        button,
        a,
        input,
        textarea{
            outline-color:#60A5FA;
        }

        button:focus,
        a:focus,
        input:focus,
        textarea:focus{
            outline:3px solid #60A5FA;
            outline-offset:4px;
        }

        .btn,
        button{
            min-height:48px;
        }

        main{
            padding-top:110px;
        }

        /* MOBILE */

        @media(max-width:991px){

            .navbar-sistema{
                flex-direction:column;
                gap:20px;
                padding:25px;
            }

            .menu-navbar{
                flex-wrap:wrap;
                justify-content:center;
                gap:18px;
            }

            .logo-navbar{
                font-size:24px;
            }

            main{
                padding-top:170px;
            }

        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <header>

        <nav class="navbar-sistema"
             aria-label="Menu principal">

            <a href="/home"
               class="logo-navbar">

                🧠 ConectaMente

            </a>

            <div class="menu-navbar">

                <a href="/home">
                    Home
                </a>

                <a href="/sobre">
                    Sobre
                </a>

                <a href="/funcionalidades">
                    Funcionalidades
                </a>

                <a href="/dashboard">
                    Dashboard
                </a>

                <a href="/controle-emocional">
                    Emoções
                </a>

                <a href="/assistente">
                    Assistente IA
                </a>

                <a href="/configuracoes">
                    Configurações
                </a>

                <a href="/contato">
                    Contato
                </a>

            </div>

        </nav>

    </header>

    <!-- CONTEÚDO -->

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

</body>

</html>
<?php /**PATH C:\xampp\htdocs\tecnologia\resources\views/layouts/app.blade.php ENDPATH**/ ?>