<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rufino Burguers</title>

    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="top">
        <div class="logo">
            <img src="oi.png" alt="imagem" width="80" height="80">
        </div>
        <div class="titulo"><h1>Rufino burguers</h1></div>
        <div class="lgn">
            <div class="btn">
                <button>carrinho</button>
            </div>
        </div>
    </div>

        <div class="botao">
            <a href="#um">Lanches</a>
            <a href="#dois">Bebidas</a>
            <a href="#tres">Acompanhamentos</a>
        </div>
</header>
<div id="popup" class="popup">
    <div class="popup-content">
        <span class="fechar">&times;</span>
        <img src="bg.png" alt="Promoção">
    </div>
</div>

<script>
    const popup = document.getElementById("popup");
    const fechar = document.querySelector(".fechar");

    fechar.onclick = () => popup.style.display = "none";

    popup.onclick = (e) => {
        if(e.target === popup){
            popup.style.display = "none";
        }
    }
    popup.style.display = "none";
    setTimeout(() => {
    popup.style.display = "flex";
    }, 3000);
</script>

<?php
$produtos = [
    ["nome" => "X-python", "preco" => "15", "img" => "k.jpg"],
    ["nome" => "X-java", "preco" => "21", "img" => "f.jpg"],
    ["nome" => "X-php", "preco" => "18", "img" => "i.jpg"],
    ["nome" => "X-sharp", "preco" => "15", "img" => "u.jpg"],
    ["nome" => "X-JS", "preco" => "21", "img" => "b.jpg"],
    ["nome" => "X-ruby", "preco" => "18", "img" => "ruby.jpg"]
];

$bebidas = [
    ["nome" => "Coca-cola", "preco" => "5", "img" => "coke.jpg"],
    ["nome" => "Sprite", "preco" => "4,50", "img" => "spri.jpg"],
    ["nome" => "Fanta", "preco" => "4,50", "img" => "ff.jpg"],
    ["nome" => "Guaraná", "preco" => "5", "img" => "guarana.jpg"],
    ["nome" => "Fanta uva", "preco" => "4", "img" => "fnt.jpg"],
    ["nome" => "Monster branco", "preco" => "8", "img" => "monster.jpg"]
];

$acompanhamentos = [
    ["nome" => "Nuggets", "preco" => "15", "img" => "p.jpg"],
    ["nome" => "Batata frita", "preco" => "21", "img" => "si.jpg"],
    ["nome" => "Onion rings", "preco" => "18", "img" => "onion.jpg"]
];
?>

<div id="um" class="burgs">
    <div class="cards">
        <?php foreach ($produtos as $p): ?>
            <div class="card">
                <img src="<?= $p['img'] ?>" alt="">
                <h2><?= $p['nome'] ?></h2>
                <p>Valor: R$ <?= $p['preco'] ?></p>
                <button class="btn">Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div id="dois" class="bebidas">
    <div class="cards">
        <?php foreach ($bebidas as $b): ?>
            <div class="card">
                <img src="<?= $b['img'] ?>" alt="">
                <h2><?= $b['nome'] ?></h2>
                <p>Valor: R$ <?= $b['preco'] ?></p>
                <button class="btn">Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div id="tres" class="acomps">
    <div class="cards">
        <?php foreach ($acompanhamentos as $a): ?>
            <div class="card">
                <img src="<?= $a['img'] ?>" alt="">
                <h2><?= $a['nome'] ?></h2>
                <p>Valor: R$ <?= $a['preco'] ?></p>
                <button class="btn">Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>
</div>
    <img class="add" src="anuncio.png" alt="">
    <div class="pet">
        <h2>Diga oi para o nosso mascote</h2>
    <model-viewer 
      src="burgerturtlerigged.glb"
      camera-controls
      auto-rotate
      environment-image="neutral"
      exposure="1"
      shadow-intensity="1"
      style="width:400px;height:300px;">
    </model-viewer>
    </div>
<footer>
    <div class="footer-container">
        <div class="copy">
            <h2>Rufino Burguers</h2>
            <p>&copy; 2026 direitos reservados</p>
        </div>
        <div class="contato">
            <h3>Contato</h3>
            <ul>
                <li> (12) 34567-8910</li>
                <li> @RufinoFuckingTastyBurger</li>
                <li> @Rufino_bgs</li>
            </ul>
        </div>
        <div class="social">
            <h3>Redes</h3>
            <div class="icons">
                <a href="#">Instagram</a>
                <a href="#">WhatsApp</a>
                <a href="#">iFood</a>
            </div>
        </div>
    </div>
</footer>
</body>
</html>