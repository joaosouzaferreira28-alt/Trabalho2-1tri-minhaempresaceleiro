<?php
function headerSection() {
    echo '
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Celeiros de Tereré</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            html, body {
                height: 100%;
                display: flex;
                flex-direction: column;
            }

            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f4;
                display: flex;
                flex-direction: column;
                min-height: 100%;
            }

            header {
                background-color: #333;
                color: white;
                padding: 10px 0;
            }

            nav ul {
                list-style: none;
                text-align: center;
            }

            nav ul li {
                display: inline;
                margin: 0 15px;
            }

            nav ul li a {
                color: white;
                text-decoration: none;
            }

            main {
                flex: 1;
                padding: 20px;
            }

            footer {
                background-color: #333;
                color: white;
                text-align: center;
                padding: 10px 0;
            }

            .footer-image {
                text-align: center;
                margin-bottom: 10px;
            }

            .footer-image img {
                max-width: 120px;
                width: 100%;
                height: auto;
            }
        </style>
    </head>
    <body>
        <header>
            <nav>
                <ul>
                    <li><a href="?page=index">Início</a></li>
                    <li><a href="?page=produtos">Produtos</a></li>
                    <li><a href="?page=contato">Contato</a></li>
                    <li><a href="?page=cadastro">Cadastrar</a></li>
                    <li><a href="?page=login">Login</a></li>
                </ul>
            </nav>
        </header>';
}

function footerSection() {
    echo '
        <footer>
            <div class="footer-image">
                <img src="https://www.lojatribalbrasil.com.br/media/catalog/product/cache/1/image/800x/9df78eab33525d08d6e5fb8d27136e95/t/e/terere_1.png" alt="Erva de Tereré" />
            </div>
            <p>&copy; 2026 Celeiros de Tereré - Todos os direitos reservados.</p>
        </footer>
    </body>
    </html>';
}

function pageIndex() {
    echo '<main><h1>Bem-vindo aos Celeiros de Tereré!</h1><p>Aqui você encontra os melhores produtos para preparar seu tereré com qualidade.</p></main>';
}

function pageProdutos() {
    echo '<main><h1>Produtos</h1>
    <section>
        <div class="produto">
            <h3>Produto 1</h3>
            <p>Descrição do produto 1.</p>
            <p>Preço: R$ 20,00</p>
        </div>
        <div class="produto">
            <h3>Produto 2</h3>
            <p>Descrição do produto 2.</p>
            <p>Preço: R$ 25,00</p>
        </div>
        <div class="produto">
            <h3>Produto 3</h3>
            <p>Descrição do produto 3.</p>
            <p>Preço: R$ 30,00</p>
        </div>
    </section></main>';
}

function pageContato() {
    echo '<main><h1>Entre em Contato Conosco</h1>
    <form action="#" method="post">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required><br>

        <label for="mensagem">Mensagem:</label><br>
        <textarea id="mensagem" name="mensagem" required></textarea><br>

        <input type="submit" value="Enviar">
    </form></main>';
}

function pageCadastro() {
    echo '<main><h1>Cadastrar-se</h1>
    <form action="#" method="post">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required><br>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required><br>

        <input type="submit" value="Cadastrar">
    </form></main>';
}

function pageLogin() {
    echo '<main><h1>Login</h1>
    <form action="#" method="post">
        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required><br>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required><br>

        <input type="submit" value="Entrar">
    </form></main>';
}

if (isset($_GET['page'])) {
    switch ($_GET['page']) {
        case 'produtos':
            headerSection();
            pageProdutos();
            footerSection();
            break;
        case 'contato':
            headerSection();
            pageContato();
            footerSection();
            break;
        case 'cadastro':
            headerSection();
            pageCadastro();
            footerSection();
            break;
        case 'login':
            headerSection();
            pageLogin();
            footerSection();
            break;
        default:
            headerSection();
            pageIndex();
            echo '<div class="celeiro-image"><p>Seu celeiro, seu tereré!</p></div>';
            footerSection();
            break;
    }
} else {
    headerSection();
    pageIndex();
    echo '<div class="celeiro-image"><p>Seu celeiro, seu tereré!</p></div>';
    footerSection();
}
?>