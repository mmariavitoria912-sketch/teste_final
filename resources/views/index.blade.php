<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sabor do Brasil</title>
<style>

  body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #fff;
    display: grid;
    grid-template-columns: 1fr 2fr 1fr;
    grid-template-rows: auto 60px;
    height: 100vh;
  }

  /* Coluna Esquerda */
  .coluna-esquerda {
    background-color: #fff;
    border-right: 1px solid #ccc;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px;
  }

  .coluna-esquerda img {
    width: 100px;
    height: 100px;
  }

  .coluna-esquerda h2 {
    font-size: 18px;
    margin: 10px 0;
  }

  .estatisticas {
    text-align: center;
    margin-top: 20px;
    border: solid 2px gray;
    width: 200px;
    height: 50px;
    border-radius: 40px;
  }

  /* Coluna Central */
  .conteudo {
    background-color: #fafafa;
    border-right: 1px solid #ccc;
    overflow-y: auto;
  }

  .conteudo h2 {
    text-align: center;
    margin: 10px 0;
  }

  .publicacao {
    background: #fff;
    margin: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    padding: 10px;
  }

  .publicacao img {
    width: 100%;
    border-radius: 5px;
    margin-top: 5px;
  }

  .publicacao-titulo {
    font-weight: bold;
    font-size: 16px;
  }

  .publicacao-info {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    color: #000000;
    margin-top: 5px;
  }

  .publicacao-acoes {
     display: grid;
     grid-template-columns: auto 1fr auto; /* votos à esquerda, espaço, comentários à direita */
     align-items: center;
     font-size: 13px;
     color: #333;
     margin-top: 5px;
     gap: 8px;
  }

  .acoes-setas {
     display: flex;
     align-items: center;
     gap: 5px;
}

  .acoes-setas img {
    width: 18px;
    height: 18px;
}

  .comentario {
    display: flex;
    align-items: center;
    gap: 5px;
 }

  .comentario img {
    width: 18px;
    height: 18px;
  }


  /* Coluna Direita */
  .coluna-direita {
    background-color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    padding: 30px;
  }

  .botao-entrar {
    background-color: #d2691e;
    color: white;
    border: none;
    border-radius: 20px;
    padding: 10px 25px;
    font-size: 16px;
    cursor: pointer;
  }

 .botao-sair {
    background-color: #d2691e;
    color: white;
    border: none;
    border-radius: 20px;
    padding: 10px 25px;
    font-size: 16px;
    cursor: pointer;
 }

  /* Rodapé */
  footer {
    grid-column: 1 / 4;
    background-color: #d2691e;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 40px;
  }

  footer .icones {
    display: flex;
    gap: 20px;
    font-size: 18px;
    /* width: 25px; */
    height: 25px; 
  }

  /* Modal */
  .modal {
      display: none;
      position: fixed;
      top:0;
      left:0;
      width:100%;
      height:100%;
      background: rgba(0,0,0,0.5);
    } 

    conteudo {
      background:#fff;
      width: 300px;
      margin:10% auto;
      padding:20px;
      border-radius:8px;
      text-align:center;
    }
 
    .conteudo input {
      width: 100%;
      padding:8px;
      margin:6px 0;
      border:1px solid #ccc;
      border-radius:5px;
    } 

    .botoes {
      display:flex;
      justify-content:space-between;
      margin-top:10px;
      
    }
 
    .botoes button {
      width:48%;
      padding:8px;
      border-radius:5px;
      cursor:pointer;
    }
 
    .cancelar {
      background: #fff;
      color: #ff772e;
      border: 1px solid #ff772e;
    }
 
    .entrar-modal {
      background: #ff772e;
      color:#fff;
      border:none;
    }

    .btn-arrow {
      background-color: lightgray;
      border: none;
      padding: 5px 5px;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .btn-arrow.ativo {
      background-color: orange;
      color: white;
    }

</style>
</head>
<body>

  <!-- Coluna Esquerda -->
  <div class="coluna-esquerda">
  @guest
    <img src="imagens/logo/logo_sabor_do_brasil.png" alt="Logo">
    <h2>Sabor do Brasil</h2>
  @endguest

  @auth
    <img src="{{ Auth::user()->foto }}" alt="Logo">
    <h2>{{ Auth::user()->name}}</h2>
  @endauth

  @guest
    <div class="estatisticas">
      <div><strong>{{ $likequant }}</strong><br>Quantidade Likes</div>
    </div>
    <div class="estatisticas">
      <div><strong>{{$deslikequant}}</strong><br>Quantidade Dislikes</div>
    </div>
  @endguest

  @auth
    <div class="estatisticas">
      <div><strong>{{ $likequantUser }}</strong><br>Quantidade Likes</div>
    </div>
    <div class="estatisticas">
      <div><strong>{{$deslikequantUser}}</strong><br>Quantidade Dislikes</div>
    </div>
  @endauth
  </div>

  <!-- Coluna Central -->
  <div class="conteudo">
    <h2>Publicações</h2>
    @foreach ($publicacoes as $publicacao)

      @guest
        <div class="publicacao">
      <div class="publicacao-titulo">{{$publicacao->titulo_prato}}</div>
      <img src="{{ asset($publicacao->foto) }}" alt="Prato 01">
      <div class="publicacao-info">
        <span>{{$publicacao->local_publi}}</span>
        <span>{{$publicacao->cidade}}</span>
      </div>
      <div class="publicacao-acoes">
        <div class="acoes-setas">
          <span><img src="imagens/icones/flecha_cima_vazia.svg" alt=""></span> <span>2</span>
          <span><img src="imagens/icones/flecha_baixo_vazia.svg" alt=""></span> <span>1</span>
        </div>
        <div class="comentario"><span><img src="imagens/icones/chat.svg" class="iconechat" alt=""></span> <span>4</span></div>  
      </div>
    </div>
      @endguest

      @auth
       <div class="publicacao">
      <div class="publicacao-titulo">{{$publicacao->titulo_prato}}</div>
      <img src="{{ asset($publicacao->foto) }}" alt="Prato 01">
      <div class="publicacao-info">
        <span>{{$publicacao->local_publi}}</span>
        <span>{{$publicacao->cidade}}</span>
      </div>
      <div class="publicacao-acoes">
        <div class="acoes-setas">
          <form method="POST" action="{{ route('publicacoes.like', $publicacao) }}">
            @csrf
              <input type="hidden" value="{{ $publicacao->id }}">
            <button class="btn-arrow" >
              <span>
                  @php
                    $liked = $publicacao->likes->where('user_id', auth()->id())->count() > 0;
                  @endphp
                  <img src="{{ asset('imagens/icones/' . ($liked ? 'flecha_cima_cheia.svg' : 'flecha_cima_vazia.svg')) }}" class="w-6 h-6">
              </span>
            </button> <span>{{ $publicacao->likes()->count() }}</span>
          </form>

          <form method="POST" action="{{ route('publicacoes.deslike', $publicacao) }}">
            @csrf
              <input type="hidden" value="{{ $publicacao->id }}">
            <button class="btn-arrow" >
              <span>
                @php
                   $desliked = $publicacao->deslikes->where('user_id', auth()->id())->count() > 0;
                @endphp
                <img src="{{ asset('imagens/icones/' . ($desliked ? 'flecha_baixo_cheia.svg' : 'flecha_baixo_vazia.svg')) }}" class="w-6 h-6">
              </span>
            </button><span>{{ $publicacao->deslikes()->count() }}</span>
        </form>
        </div>
        <div class="comentario"><span><img src="imagens/icones/chat.svg" class="iconechat" alt=""></span> <span>4</span></div>  
      </div>
    </div>
      @endauth
    @endforeach
  </div>

  <!-- Coluna Direita -->
  <div class="coluna-direita">

    @guest
        <button id="abrirModal" class="botao-entrar">Entrar</button>
    @endguest
 
    @auth
        <form method="POST" action="{{ route('logout') }}">
        @csrf
            <button type="submit" class="botao-sair">Sair</button>
        </form>
    @endauth

  </div>

  <!-- Rodapé -->
  <footer>
    <span>Sabor do Brasil</span>
    <div class="icones">
      <img src="/imagens/icones/Instagram.svg" alt="">
      <img src="/imagens/icones/Twitter.svg" alt="">
      <img src="/imagens/icones/Whatsapp.svg" alt="">
      <img src="/imagens/icones/Globe.svg" alt="">
    </div>
    <span>Copyright - 2025</span>
  </footer>

  <!--MODAL DE LOGIN-->
  @guest
  <div id="modalLogin" class="modal">
    <div class="conteudo">
      <h3>Login</h3>
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="text" name="email" id="email" placeholder="Digite seu email" required>
        <input type="password" name="password" id="password" placeholder="Digite sua senha" required>
        <div class="botoes">
          <button type="button" id="cancelarLogin" class="cancelar">Cancelar</button>
          <button type="submit" class="entrar-modal">Entrar</button>
        </div>
      </form>
    </div>
  </div>
  @endguest

  <script>

    @guest
    const modal = document.getElementById('modalLogin');
    const abrir = document.getElementById('abrirModal');
    const cancelar = document.getElementById('cancelarLogin');
 
    if(abrir) abrir.onclick = () => modal.style.display = 'block';
    if(cancelar) cancelar.onclick = () => modal.style.display = 'none';
    window.onclick = e => { if(e.target === modal) modal.style.display = 'none'; };
    @endguest

  </script>

</body>
</html>