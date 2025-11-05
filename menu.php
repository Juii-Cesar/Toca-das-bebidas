<?php 
session_start();
include('conexao.php');

?>




<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Toca das bebidas - Cardápio</title>

    <script>
        (function() {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>

    <link rel="stylesheet" href="assets/css/style.css" />
    <script src="assets/js/script.js" defer></script>
    <script src="assets/js/cart.js" defer></script>
    <script src="assets/js/auth.js" defer></script>
    <script src="assets/js/sessao.js" defer></script>
</head>
<body>

    <!-- menu nav -->
    <header>
        <nav class="nav-bar">
        <div class="nav-section">
            <div class="logo">
                <img id="nav-logo" src="assets/img/iconebebida.png" alt="Logo Estação 50" />
                <h1>Toca das Bebidas</h1>
            </div>
        </div>

        <div class="nav-section">
            <div class="nav-list">
                <ul>
                    <li class="nav-item"><a href="index.php" class="nav-link">Início</a></li>
                    <li class="nav-item"><a href="menu.php" class="nav-link">Cardápio</a></li>
                </ul>
            </div>
        </div>

        <div class="nav-section">
            <div class="action-buttons">
                <a href="shopcar.php" class="cart-button-link">
                    <div class="cart-icon-wrapper">
                        <img class="nav-img" id="cart-icon-header" src="assets/img/cart(white).png" alt="Carrinho" />
                    </div>
                    <div class="cart-info">
                        <span class="cart-total">R$ 0,00</span>
                        <span class="cart-count">0 itens</span>
                    </div>
                </a>
                <div class="login-button">
                    <button id="openModalBtn">
                        <img class="nav-img" id="login-icon-header" src="assets/img/account(white).png" alt="Login">
                    </button>
                </div>
                <div class="mobile-menu-icon">
                    <button id="mobile-menu-toggle">
                        <img class="icon" id="mobile-menu-icon-img" src="assets/img/img_reserve/menu_white_36dp.png" alt="Abrir Menu" />
                    </button>
                </div>
            </div>
        </div>
    </nav>

        <!-- MOBILE -->
        <div class="menu-mobile">
            <ul>
                <li class="nav-item">
                    <a href="index.php" class="nav-link">
                        <img class="nav-img" id="home-mobile-header-mobile" src="assets/img/home(white).png" />
                    </a>
                </li>
                <li class="nav-item">
                    <a href="menu.php" class="nav-link">
                        <img class="nav-img" id="cardapio-menu-header-mobile" src="assets/img/menu(white).png" />
                    </a>
                </li>
            </ul>

            <div class="login-button">
                <button id="openModalBtnMobile">
                    <img class="nav-img" id="login-icon-header-mobile" src="assets/img/account(white).png" alt="Login" />
                </button>
            </div>

            <div class="theme-toggle">
                <button id="theme-toggle-btn-mobile" title="Alternar tema">
                    <img src="assets/img/darkmode.png" alt="Ícone Tema Escuro">
                </button>
            </div>
        </div>

        <!-- sub nav -->
        <div class="sub-nav-bar">
            <ul class="sub-nav-list">
                <li><a href="#" class="category-btn active" data-target="pizzas">Breja</a></li>
                <li><a href="#" class="category-btn" data-target="calzones">Licor</a></li>
                <li><a href="#" class="category-btn" data-target="hamburgueres">Whisky</a></li>
                <li><a href="#" class="category-btn" data-target="bebidas">Bebidas</a></li>
                
            </ul>
        </div>
    </header>

  <!-- conteúdo cardápio -->
<div class="menu-container active" id="pizzas">
    <h2>Cervejas</h2>

    <div class="filters">
        <button class="filter-button">Sem gelo</button>
        <button class="filter-button">Adicional de Gelo</button>
    </div>

    <div class="pizza-list">

        <div class="pizza-card" data-image="assets/img/Brejas/heineken.jpg">
            <div class="pizza-info">
                <h3>Heineken</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="30cm" data-price="6.00">1 unidade </button>
                    <button class="size-btn" data-size="40cm" data-price="35.00">6 unidades</button>
                    <button class="size-btn" data-size="45cm" data-price="60.00">12 unidades</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/Brejas/heineken.jpg" alt="Heineken" />
        </div>

        <div class="pizza-card" data-image="assets/img/Brejas/stella artois.jpg">
            <div class="pizza-info">
                <h3>Stella Artois</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="30cm" data-price="4.50">1 unidade</button>
                    <button class="size-btn" data-size="40cm" data-price="27.00">6 unidade</button>
                    <button class="size-btn" data-size="45cm" data-price="48.00">12 unidade</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/Brejas/stella artois.jpg" alt="stellaArtois" />
        </div>

        <div class="pizza-card" data-image="assets/img/Brejas/budweiser.jpg">
            <div class="pizza-info">
                <h3>Budweiser</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="30cm" data-price="1.99">1 unidade</button>
                    <button class="size-btn" data-size="40cm" data-price="10.00">6 unidade</button>
                    <button class="size-btn" data-size="45cm" data-price="20.00">12 unidade</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/Brejas/budweiser.jpg" alt="Pizza Frango c/ Catupiry" />
        </div>

        <div class="pizza-card" data-image="assets/img/Brejas/corona.jpg">
            <div class="pizza-info">
                <h3>Corona</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="30cm" data-price="4.00">1 unidade</button>
                    <button class="size-btn" data-size="40cm" data-price="24.00">6 unidade</button>
                    <button class="size-btn" data-size="45cm" data-price="44.00">12 unidade</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/Brejas/corona.jpg" alt="corona" />
        </div>

        <div class="pizza-card" data-image="assets/img/Brejas/imperio.jpg">
            <div class="pizza-info">
                <h3>Imperio</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="30cm" data-price="4.00">1 unidade</button>
                    <button class="size-btn" data-size="40cm" data-price="24.00">6 unidade</button>
                    <button class="size-btn" data-size="45cm" data-price="44.00">12 unidade</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/Brejas/imperio.jpg" alt="Imperio" />
        </div>

        <div class="pizza-card" data-image="assets/img/Brejas/becks.jpg">
            <div class="pizza-info">
                <h3>Becks</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="30cm" data-price="6.00">1 unidade</button>
                    <button class="size-btn" data-size="40cm" data-price="35.00">6 unidade</button>
                    <button class="size-btn" data-size="45cm" data-price="60.00">12 unidade</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/Brejas/becks.jpg" alt="Pizza Portuguesa" />
        </div>

    </div>
</div>

<div class="menu-container" id="calzones">
    <h2>Licores</h2>

    <div class="filters">
        <button class="filter-button">Sem gelo</button>
        <button class="filter-button">Adicional de Gelo</button>
    </div>

    <div class="pizza-list">

        <div class="pizza-card" data-image="assets/img/LICOR/43.webp">
            <div class="pizza-info">
                <h3>43</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="P" data-price="118.00">1 unidade</button>
                    <button class="size-btn" data-size="M" data-price="340.00">3 unidade</button>
                    <button class="size-btn" data-size="G" data-price="531.00">5 unidade</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/LICOR/43.webp" alt="43" />
        </div>

        <div class="pizza-card" data-image="assets/img/LICOR/cointreau.webp">
            <div class="pizza-info">
                <h3>Cointreau</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="P" data-price="125.00">1 unidade</button>
                    <button class="size-btn" data-size="M" data-price="348.00">3 unidade</button>
                    <button class="size-btn" data-size="G" data-price="548.00">5 unidade</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/LICOR/cointreau.webp" alt="cointreau" />
        </div>

        <div class="pizza-card" data-image="assets/img/LICOR/amarula.webp">
            <div class="pizza-info">
                <h3>amarula</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="P" data-price="129.00">1 unidade</button>
                    <button class="size-btn" data-size="M" data-price="355.00">3 unidade</button>
                    <button class="size-btn" data-size="G" data-price="565.00">5 unidade</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/LICOR/amarula.webp" alt="Amarula" />
        </div>

        <div class="pizza-card">
            <div class="pizza-info">
                <h3>Ballena Morango</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="P" data-price="175.00">1 unidade</button>
                    <button class="size-btn" data-size="M" data-price="380.00">3 unidade</button>
                    <button class="size-btn" data-size="G" data-price="610.00">5 unidade</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/LICOR/BallenaMorango.webp" alt="BallenaMorango" />
        </div>

        <div class="pizza-card">
            <div class="pizza-info">
                <h3>Amarula Coffe</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="P" data-price="129.00">1 unidade</button>
                    <button class="size-btn" data-size="M" data-price="355.00">3 unidade</button>
                    <button class="size-btn" data-size="G" data-price="565.00">5 unidade</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/LICOR/amarulaCoffe.webp" alt="amarulaCoffe" />
        </div>

        <div class="pizza-card">
            <div class="pizza-info">
                <h3>Amarula Raspberry</h3>
                <div class="tags size-selector">
                    <button class="size-btn" data-size="P" data-price="129.00">P</button>
                    <button class="size-btn" data-size="M" data-price="355.00">M</button>
                    <button class="size-btn" data-size="G" data-price="560.00">G</button>
                </div>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/LICOR/amarulaRaspberry.webp" alt="amarulaRaspberry" />
        </div>



    </div>
</div>

<div class="menu-container" id="hamburgueres">
    <h2>Whisky</h2>

    <div class="filters">
        <button class="filter-button">sem gelo</button>
        <button class="filter-button">Adicional de Gelo</button>
    </div>

    <div class="pizza-list">

        <div class="pizza-card sem-tamanho" data-image="/img/hamb/bacon.jpg">
            <div class="pizza-info">
                <h3>Old Parr - $143 </h3>
                <p class="product-description">
                    
                </p>
                <button class="buy-button" data-price="143.00">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/Whisky/Old Parr.webp" alt="Old Parr" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Johnnie walker Black - $158</h3>
                <p class="product-description">
                    
                </p>
                <button class="buy-button" data-price="158.00">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/Whisky/Johnnie walker Black.webp" alt="Johnnie walker" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Jack Daniels - $138</h3>
                <p class="product-description">
                    
                </p>
                <button class="buy-button" data-price="138.00">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/Whisky/Jack Daniels.webp" alt="jackDaniels" />
        </div>

    </div>
</div>

<div class="menu-container" id="bebidas">
    <h2>BEBIDAS</h2>

    <div class="filters">
        <button class="filter-button">sem gelo</button>
        <button class="filter-button">Adicional de gelo </button>
    </div>

    <div class="pizza-list">

        <div class="pizza-card sem-tamanho" data-image="assets/img/bebidas/coca 1,5L.png">
            <div class="pizza-info">
                <h3>Coca-Cola 1,5L</h3>
                <button class="buy-button" data-price="10.00">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/coca 1,5L.png" alt="Coca cola" />
        </div>

        <div class="pizza-card sem-tamanho" data-="assets/img/bebidas/coca 1,5L 0.png">
            <div class="pizza-info">
                <h3>Coca-Cola Zero 1,5L</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/coca 1,5L 0.png" alt="Coca cola 0" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Guaraná Antartica 1,5L</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/guarana 1,5L.png" alt="Guarana" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Guaraná Zero 1,5L</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/guarana 1,5L 0.png" alt="Guarana 0" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Del Valle Uva</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/del valle uva.png" alt="Valle Uva" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Del Valle Pêssego</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/del valle pessego.png" alt="Valle Pêssego" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Del Valle Manga</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/del valle manga.png" alt="Valle Manga" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Del Valle Maracujá</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/del valle maracuja.png" alt="Valle Maracujá" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Tônica</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/tonica.png" alt="Tônica" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Schweppes</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/schweppes.png" alt="Schweppes" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>H2O</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/h20.png" alt="H2O" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Limoneto</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/limoneto.png" alt="Limoneto" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Água com gás</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/agua c gas.png" alt="Água com gás" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Água sem gás</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/agua s gas.png" alt="Água sem gás" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Guaracamp</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/guaracamp.png" alt="Guaracamp" />
        </div>

        <div class="pizza-card sem-tamanho">
            <div class="pizza-info">
                <h3>Água 1.5L</h3>
                <button class="buy-button">COMPRAR</button>
                <div class="product-error-message"></div>
            </div>
            <img src="assets/img/bebidas/agua 1.5L.png" alt="Água 1,5L" />
        </div>

    </div>
</div>

<!-- rodapé -->
<footer class="footer">
    <div class="footer-section">
        <div class="font-controls">
            <span>A-</span>
            <button id="decrease-font-btn" title="Diminuir fonte">A</button>
            <button id="increase-font-btn" title="Aumentar fonte">A</button>
            <span>A+</span>
        </div>
    </div>

    <div class="footer-section footer-center">
        <p>&copy; 2025 Estação 50 — Todos os direitos reservados.</p>
    </div>

    <div class="footer-section">
        <div class="theme-toggle">
            <button id="theme-toggle-btn" title="Alternar tema">
                <img src="assets/img/darkmode.png" alt="Ícone Tema Escuro">
            </button>
        </div>
    </div>
</footer>

<!-- janela login -->
<div id="loginModal" class="modal-overlay hidden">
    <div class="modal-content">
        <img src="assets/img/img_reserve/close_black_36dp.png" id="close-icon-header" alt="Fechar" class="close-btn">
        <h2>Acessar minha conta</h2>
        <form>
            <label for="identificador">Usuário ou E-mail</label>
            <input type="text" id="identificador" name="identificador" placeholder="Digite seu usuário ou e-mail" required>

            <label for="senha">Senha</label>
            <div class="password-wrapper">
                <input type="password" id="senha" placeholder="Digite a sua senha" required>
                <button type="button" class="toggle-password" aria-label="Mostrar/ocultar senha">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-eye-off-icon">
                        <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>
                        <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
                        <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>
                        <path d="m2 2 20 20"/>
                    </svg>
                </button>
            </div>

            <div class="forgot-password">
                <a href="account.php">Não possui uma conta?</a>
            </div>

            <div class="error-message login-error"></div>
            <button type="submit" class="login-submit">Entrar</button>
        </form>
    </div>
</div>

<!-- cart mobile (inferior) -->
<div class="mobile-cart-bar">
    <a href="shopcar.php" class="cart-button-link-mobile">
        <div class="cart-icon-wrapper-mobile">
            <img class="nav-img" id="cart-icon-header" src="assets/img/cart(white).png" alt="Carrinho" />
            <span class="cart-count-mobile-badge">0</span>
        </div>
        <div class="cart-info-mobile">
            <span>Ver carrinho</span>
        </div>
        <div class="cart-total-mobile">
            <span>R$ 0,00</span>
        </div>
    </a>
</div>

<div id="top-notification" class="top-notification-bar">
    <span id="top-notification-message"></span>
</div>

</body>
</html>
