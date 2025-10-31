<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sabor do Brasil</title>

</head>

<style>
  body {
    font-family: Arial, sans-serif;
    background: #f9f9f9;
    margin: 0;
}

.container {
    display: grid;
    grid-template-columns: 1fr 2fr 1fr;
    gap: 20px;
    padding: 30px;
}

.profile {
    border-right: 2px solid #D97014;
    padding-right: 20px;
}

.profile .logo {
    width: 130px;
    margin-bottom: 10px;
}

.profile-line {
    border: 0;
    border-top: 2px solid #D97014;
    margin: 10px 0;
}

.main {
    background: #fff;
    border: 2px solid #C2BEBE;
    padding: 15px;
}

.header {
    text-align: center;
    color: #000000;
    margin-bottom: 20px;
}

.post {
    display: flex;
    align-items: flex-start;
    margin-bottom: 15px;
}

.post-img {
    width: 120px;
    height: 80px;
    object-fit: cover;
    margin-right: 15px;
    border-radius: 8px;
}

.post-content h3 {
    margin: 0 0 5px 0;
}

.login {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    padding-left: 20px;
}

.login button {
    background: #D97014;
    color: #fff;
    border: none;
    padding: 10px 25px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
}

.login p {
    margin-bottom: 10px;
}

.modal {
    display: none;
    position: fixed;
    z-index: 10;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background: rgba(0,0,0,0.4);
}

.modal-content {
    background: #fff;
    margin: 10% auto;
    padding: 24px 30px;
    border: 1px solid #C2BEBE;
    width: 320px;
    border-radius: 8px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.12);
    position: relative;
}

.close {
    position: absolute;
    right: 16px;
    top: 14px;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
}

.modal form input {
    display: block;
    width: 95%;
    margin-bottom: 16px;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.modal button.entrar {
    background: #D97014;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    margin-right: 10px;
}

.modal button.cancelar {
    background: #fff;
    color: #D97014;
    border: 2px solid #D97014;
    padding: 8px 16px;
    border-radius: 4px;
}

.modal button {
    cursor: pointer;
}
</style> 

<body>
    <div class="container">
        <div class="profile">
            <img src={{asset('imagens/logo/logo_sabor_do_brasil.png')}} alt="Logo Sabor do Brasil" class="logo">
            <h2>Sabor do Brasil</h2>
            <hr class="profile-line">
            <p>Likes: 9     Dislikes: 12</p>
        </div>
        
        <div class="main">
            <h2 class="header">Publicações</h2>
            <div class="post">
                <img src={{asset('imagens/publicacao/publicacao01.png')}} alt="Publi 01" class="post-img">
                <div class="post-content">
                    <h3>Título do prato 01</h3>
                    <p>Local 01 - Maceió-AL</p>
                    <p>👍 2 | 👎 1 | 💬 4</p>
                </div>
            </div>

            <div class="post2">
                <img src={{asset('imagens/publicacao/publicacao01.png')}} alt="Publi 01" class="post-img">
                <div class="post-content">
                    <h3>Título do prato 01</h3>
                    <p>Local 01 - Maceió-AL</p>
                    <p>👍 2 | 👎 1 | 💬 4</p>
                </div>
            </div>

            <div class="post3">
                <img src={{asset('imagens/publicacao/publicacao01.png')}} alt="Publi 01" class="post-img">
                <div class="post-content">
                    <h3>Título do prato 01</h3>
                    <p>Local 01 - Maceió-AL</p>
                    <p>👍 2 | 👎 1 | 💬 4</p>
                </div>
            </div>
            <!-- Repita .post para outros pratos -->
        </div>

        <!-- Coluna Login/Menu Usuário -->
        <div class="login">
            @guest
                <button id="loginBtn">Entrar</button>
            @endguest
            @auth
                <p>Bem-vindo, {{ Auth::user()->name }}!</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Sair</button>
                </form>
            @endauth
        </div>
    </div> 
    
    <!-- Modal de Login -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span id="closeModal" class="close">&times;</span>
            <h3>Login</h3>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="text" name="name" placeholder="Digite seu nome" required>
                <input type="password" name="password" placeholder="Digite sua senha" required>
                <button type="submit" class="entrar">Entrar</button>
                <button type="button" class="cancelar" id="cancelBtn">Cancelar</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('loginBtn')?.addEventListener('click', function() {
            document.getElementById('loginModal').style.display = 'block';
        });
        document.getElementById('closeModal')?.addEventListener('click', function() {
            document.getElementById('loginModal').style.display = 'none';
        });
        document.getElementById('cancelBtn')?.addEventListener('click', function() {
            document.getElementById('loginModal').style.display = 'none';
        });
        window.onclick = function(event) {
            if (event.target == document.getElementById('loginModal')) {
                document.getElementById('loginModal').style.display = 'none';
            }
        }; -->
    </script> 
 </body> -->
 </html> --> -->