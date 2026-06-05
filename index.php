<?php
session_start();

// Petit prototype de boutique de jeux (très basique)

$games = [
    1 => ['id' => 1, 'title' => 'The elder scrolls V', 'price' => 19.99, 'desc' => 'Action RPG .', 'img' => 'https://www.instant-gaming.com/fr/1512-acheter-the-elder-scrolls-v-skyrim-special-edition-special-edition-pc-jeu-steam/?srsltid=AfmBOormZuqsrnhuEs8W0Yts3H54iThXsob32ZA5YCP1i6LfDFD-FHah'],
    2 => ['id' => 2, 'title' => 'Persona 5', 'price' => 9.99, 'desc' => 'JRPG classique.', 'img' => 'https://via.placeholder.com/200x100?text=SkyRacers'],
    3 => ['id' => 3, 'title' => 'Fallout 4', 'price' => 14.49, 'desc' => 'Jeu d’aventure et énigmes.', 'img' => 'https://via.placeholder.com/200x100?text=Mystery+Manor'],
];

function find_game($id) {
    global $games;
    return $games[$id] ?? null;
}

function render_header($title = 'Magasin') {
    echo "<!doctype html><html lang=\"fr\"><head><meta charset=\"utf-8\"><meta name=\"viewport\" content=\"width=device-width,initial-scale=1\"><title>".htmlspecialchars($title)."</title><link rel=\"stylesheet\" href=\"styles.css\"></head><body><header><h1>MiniStore</h1><nav><a href=\"?\">Accueil</a> | <a href=\"?page=cart\">Panier</a> | <a href=\"?page=login\">Se connecter</a></nav></header><main>";
}



$page = $_GET['page'] ?? 'home';

// Initialiser le panier
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($page === 'add') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id && ($game = find_game($id))) {
        if (!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 0;
        $_SESSION['cart'][$id]++;
    }
    header('Location: ?page=cart');
    exit;
}

if ($page === 'remove') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id && isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header('Location: ?page=cart');
    exit;
}

if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user'] ?? '');
    if ($user !== '') {
        $_SESSION['user'] = $user; // mock login
        header('Location: ?');
        exit;
    }
}

if ($page === 'logout') {
    unset($_SESSION['user']);
    header('Location: ?');
    exit;
}

// Pages
if ($page === 'home') {
    render_header('Accueil');
    echo '<section class="games">';
    foreach ($games as $g) {
        echo '<article class="game">';
        echo '<img src="'.htmlspecialchars($g['img']).'" alt="">';
        echo '<h2>'.htmlspecialchars($g['title']).'</h2>';
        echo '<p>'.htmlspecialchars($g['desc']).'</p>';
        echo '<p class="price">'.number_format($g['price'],2).' €</p>';
        echo '<p><a class="btn" href="?page=game&id='.$g['id'].'">Voir</a> <a class="btn" href="?page=add&id='.$g['id'].'">Ajouter</a></p>';
        echo '</article>';
    }
    echo '</section>';
    render_footer();
    exit;
}

if ($page === 'game') {
    $id = (int)($_GET['id'] ?? 0);
    $game = find_game($id);
    if (!$game) {
        header('HTTP/1.1 404 Not Found');
        echo 'Jeu introuvable';
        exit;
    }
    render_header($game['title']);
    echo '<div class="product">';
    echo '<img src="'.htmlspecialchars($game['img']).'" alt="">';
    echo '<h2>'.htmlspecialchars($game['title']).'</h2>';
    echo '<p>'.htmlspecialchars($game['desc']).'</p>';
    echo '<p class="price">'.number_format($game['price'],2).' €</p>';
    echo '<p><a class="btn" href="?page=add&id='.$game['id'].'">Ajouter au panier</a></p>';
    echo '</div>';
    render_footer();
    exit;
}

if ($page === 'cart') {
    render_header('Panier');
    echo '<h2>Votre panier</h2>';
    if (empty($_SESSION['cart'])) {
        echo '<p>Panier vide.</p>';
    } else {
        $total = 0;
        echo '<ul class="cart">';
        foreach ($_SESSION['cart'] as $id => $qty) {
            $g = find_game($id);
            if (!$g) continue;
            $line = $g['price'] * $qty;
            $total += $line;
            echo '<li>'.htmlspecialchars($g['title']).' × '.intval($qty).' — '.number_format($line,2).' € <a href="?page=remove&id='.$id.'">Supprimer</a></li>';
        }
        echo '</ul>';
        echo '<p class="total">Total: '.number_format($total,2).' €</p>';
      
    }
    render_footer();
    exit;
}

if ($page === 'login') {
    render_header('Connexion');
    if (isset($_SESSION['user'])) {
        echo '<p>Connecté en tant que '.htmlspecialchars($_SESSION['user']).' — <a href="?page=logout">Se déconnecter</a></p>';
    } else {
        echo '<form method="post" class="form-login"><label>Nom: <input name="user"></label><button>Se connecter</button></form>';
    }
    render_footer();
    exit;
}

// Fallback
header('HTTP/1.1 404 Not Found');
echo 'Page non trouvée';
