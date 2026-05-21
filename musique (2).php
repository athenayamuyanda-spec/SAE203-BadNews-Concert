<?php

/* ================= CONNEXION ================= */

function connexion() {
    return mysqli_connect(
        "localhost",
        "rachelyamummivel",
        "2007RACHEL.yyl",
        "rachelyamummivel_musique"
    );
}

$connexion = connexion();

// Définition de $espace dès le début pour le hero
$espace = $_POST['espace'] ?? null;

// ✅ Endpoint AJAX pour retourner les villes en JSON
if (isset($_GET['get_villes'])) {
    $res = mysqli_query($connexion, "SELECT nom, distance_depuis_paris AS distance FROM villes ORDER BY nom ASC");
    $villes = [];
    while ($v = mysqli_fetch_assoc($res)) {
        $villes[] = $v;
    }
    header('Content-Type: application/json');
    echo json_encode($villes);
    exit;
}

?>

<html>
<head>
<title>BadNews Concert</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">

<style>

/* ========== RESET & BASE ========== */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

::-webkit-scrollbar { width: 7px; }
::-webkit-scrollbar-track { background: #1e1e1e; }
::-webkit-scrollbar-thumb { background: #c0392b; border-radius: 10px; }
::-webkit-scrollbar-thumb:hover { background: #e74c3c; }

body {
    background-color: #1a1a1a;
    color: #e8e8e8;
    font-family: 'Inter', sans-serif;
    text-align: center;
    min-height: 100vh;
}

/* ========== HEADER ========== */
/* ========== NAVBAR ========== */
navbar {
    display: none;
}

.navbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    background: rgba(17,17,17,0.95);
    backdrop-filter: blur(10px);
    border-bottom: 2px solid #c0392b;
    padding: 0 40px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 20px rgba(0,0,0,0.5);
}

.navbar-logo {
    font-family: 'Rajdhani', sans-serif;
    font-size: 1.6em;
    font-weight: 700;
    color: #fff;
    letter-spacing: 4px;
    text-transform: uppercase;
    text-decoration: none;
}

.navbar-logo span {
    color: #e74c3c;
}

.navbar-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.btn-nav {
    background: transparent;
    color: #ccc;
    border: 1px solid #3a3a3a;
    border-radius: 8px;
    padding: 8px 20px;
    font-family: 'Inter', sans-serif;
    font-size: 0.85em;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.25s ease;
}

.btn-nav:hover {
    border-color: #e74c3c;
    color: #e74c3c;
    background: rgba(231,76,60,0.08);
}

.btn-nav.primary {
    background: #c0392b;
    color: #fff;
    border-color: #c0392b;
}

.btn-nav.primary:hover {
    background: #e74c3c;
    border-color: #e74c3c;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(231,76,60,0.4);
}

/* Modal overlay pour les espaces */
.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.75);
    z-index: 2000;
    justify-content: center;
    align-items: center;
}

.modal-overlay.active {
    display: flex;
}

.modal-box {
    background: #222;
    border: 1px solid #2e2e2e;
    border-top: 3px solid #e74c3c;
    border-radius: 16px;
    padding: 35px 45px;
    min-width: 340px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.7);
    position: relative;
    text-align: center;
}

.modal-close {
    position: absolute;
    top: 14px;
    right: 18px;
    background: none;
    border: none;
    color: #666;
    font-size: 1.3em;
    cursor: pointer;
    transition: color 0.2s;
}

.modal-close:hover { color: #e74c3c; }

/* ========== HERO ========== */
.hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 80px 20px 60px;
    overflow: hidden;
    text-align: center;
}

.hero-bg {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(to bottom, rgba(0,0,0,0.65) 0%, rgba(20,0,0,0.8) 100%),
        url('https://images.unsplash.com/photo-1501386761578-eee38b11f7a3?w=1600&q=80') center/cover no-repeat;
    z-index: 0;
}

.hero-content {
    position: relative;
    z-index: 1;
    max-width: 700px;
}

.hero-badge {
    display: inline-block;
    background: rgba(231,76,60,0.15);
    border: 1px solid rgba(231,76,60,0.4);
    color: #e74c3c;
    font-size: 0.78em;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 6px 16px;
    border-radius: 20px;
    margin-bottom: 22px;
}

h1 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 4em;
    font-weight: 700;
    color: #ffffff;
    letter-spacing: 6px;
    text-transform: uppercase;
    line-height: 1.1;
    margin-bottom: 20px;
    text-shadow: 0 2px 20px rgba(0,0,0,0.8);
}

h1 span.accent {
    color: #e74c3c;
}

.hero-desc {
    font-size: 1.05em;
    color: #bbb;
    line-height: 1.75;
    margin-bottom: 35px;
    max-width: 560px;
    margin-left: auto;
    margin-right: auto;
}

.hero-cta {
    display: inline-block;
    background: #c0392b;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 14px 36px;
    font-family: 'Inter', sans-serif;
    font-size: 0.95em;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(192,57,43,0.4);
}

.hero-cta:hover {
    background: #e74c3c;
    transform: translateY(-3px);
    box-shadow: 0 10px 28px rgba(231,76,60,0.5);
}

.hero-scroll {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1;
    color: #555;
    font-size: 0.78em;
    letter-spacing: 2px;
    text-transform: uppercase;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50%       { transform: translateX(-50%) translateY(6px); }
}

/* ========== CONTENU PRINCIPAL ========== */
.main-content {
    padding-top: 30px;
}

h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 1.5em;
    font-weight: 700;
    color: #e74c3c;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin: 25px 0 15px;
}

h3 {
    font-size: 1em;
    font-weight: 600;
    color: #aaa;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin: 25px 0 12px;
}

hr {
    border: none;
    border-top: 1px solid #2e2e2e;
    margin: 35px auto;
    width: 85%;
}

/* ========== FORMULAIRE ESPACE ========== */
.form-espace {
    background: #222;
    border: 1px solid #333;
    border-radius: 12px;
    display: inline-block;
    padding: 30px 50px;
    margin: 10px auto 25px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.4);
}

.form-espace p {
    margin: 12px 0;
    font-size: 1em;
    color: #ccc;
    cursor: pointer;
    transition: color 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.form-espace p:hover {
    color: #e74c3c;
}

/* ========== INPUTS & SELECT ========== */
input[type="text"],
input[type="email"],
input[type="date"],
input[type="number"],
input[type="password"],
select {
    background-color: #2a2a2a;
    color: #e8e8e8;
    border: 1px solid #3a3a3a;
    border-radius: 8px;
    padding: 10px 14px;
    margin: 6px 0;
    font-family: 'Inter', sans-serif;
    font-size: 0.95em;
    width: 280px;
    transition: border-color 0.25s, box-shadow 0.25s;
    outline: none;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="date"]:focus,
input[type="number"]:focus,
input[type="password"]:focus,
select:focus {
    border-color: #e74c3c;
    box-shadow: 0 0 0 3px rgba(231,76,60,0.15);
}

input[type="radio"] {
    accent-color: #e74c3c;
    width: 16px;
    height: 16px;
    cursor: pointer;
}

/* ========== BOUTONS ========== */
input[type="submit"] {
    background-color: #c0392b;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 11px 30px;
    font-family: 'Inter', sans-serif;
    font-size: 0.9em;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
    margin-top: 12px;
    transition: background-color 0.25s, transform 0.2s, box-shadow 0.25s;
    box-shadow: 0 4px 14px rgba(192,57,43,0.35);
}

input[type="submit"]:hover {
    background-color: #e74c3c;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(231,76,60,0.45);
}

input[type="submit"]:active {
    transform: translateY(0);
    box-shadow: 0 2px 8px rgba(192,57,43,0.3);
}

/* ========== CARTES GROUPES ========== */
.conteneur-cartes {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 24px;
    padding: 10px 20px 30px;
}

.carte {
    background: #222;
    border: 1px solid #2e2e2e;
    border-radius: 14px;
    width: 290px;
    padding: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    animation: fadeUp 0.5s ease both;
}

.carte:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.5);
    border-color: #c0392b;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(25px); }
    to   { opacity: 1; transform: translateY(0); }
}

.carte img {
    width: 100%;
    height: 190px;
    object-fit: cover;
    border-radius: 10px;
    transition: transform 0.35s ease;
}

.carte:hover img {
    transform: scale(1.03);
}

.carte h3 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 1.3em;
    font-weight: 700;
    color: #fff;
    margin: 14px 0 6px;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.carte p {
    color: #999;
    font-size: 0.9em;
    margin: 4px 0;
}

.carte p strong {
    color: #e74c3c;
}

/* ========== FORMULAIRE RESERVATION ========== */
.form-reservation {
    background: #222;
    border: 1px solid #2e2e2e;
    border-radius: 14px;
    display: inline-block;
    padding: 30px 45px;
    margin: 10px auto 25px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.4);
    text-align: left;
    min-width: 360px;
}

.form-reservation p {
    margin: 14px 0;
    color: #bbb;
    font-size: 0.9em;
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* ========== SUGGESTIONS VILLES ========== */
#suggestions {
    background: #2a2a2a;
    border: 1px solid #e74c3c;
    border-top: none;
    width: 280px;
    margin: 0 auto;
    text-align: left;
    position: absolute;
    z-index: 999;
    display: none;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    left: 50%;
    transform: translateX(-50%);
    overflow: hidden;
}

#suggestions div {
    padding: 10px 14px;
    cursor: pointer;
    border-bottom: 1px solid #333;
    color: #ccc;
    font-size: 0.9em;
    transition: background 0.2s, color 0.2s;
}

#suggestions div:last-child { border-bottom: none; }

#suggestions div:hover {
    background-color: #3a1a1a;
    color: #e74c3c;
}

/* ========== ESPACE ADMIN ========== */
.admin-stats {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 18px;
    margin: 20px auto;
    max-width: 850px;
    padding: 0 20px;
}

.stat-card {
    background: #222;
    border: 1px solid #2e2e2e;
    border-radius: 14px;
    padding: 24px 32px;
    min-width: 210px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    border-color: #c0392b;
}

.stat-card .stat-valeur {
    font-family: 'Rajdhani', sans-serif;
    font-size: 2.2em;
    font-weight: 700;
    color: #e74c3c;
}

.stat-card .stat-label {
    font-size: 0.78em;
    color: #777;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-top: 6px;
}

table.tableau-admin {
    width: 90%;
    max-width: 900px;
    margin: 15px auto;
    border-collapse: collapse;
    font-size: 0.92em;
    border-radius: 10px;
    overflow: hidden;
}

table.tableau-admin th {
    background: #2a2a2a;
    color: #e74c3c;
    padding: 12px 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.82em;
    border-bottom: 2px solid #c0392b;
    font-weight: 600;
}

table.tableau-admin td {
    padding: 11px 16px;
    border-bottom: 1px solid #2a2a2a;
    color: #ccc;
    transition: background 0.2s, color 0.2s;
}

table.tableau-admin tr:hover td {
    background-color: #2a2a2a;
    color: #fff;
}

/* ========== MESSAGES ========== */
.erreur {
    color: #e74c3c;
    font-weight: 600;
    background: rgba(192,57,43,0.1);
    border: 1px solid rgba(192,57,43,0.3);
    border-radius: 8px;
    padding: 10px 22px;
    display: inline-block;
    margin: 10px 0;
    font-size: 0.9em;
}

.succes {
    color: #2ecc71;
    font-weight: 600;
    background: rgba(46,204,113,0.08);
    border: 1px solid rgba(46,204,113,0.25);
    border-radius: 8px;
    padding: 10px 22px;
    display: inline-block;
    margin: 10px 0;
    font-size: 0.9em;
}

/* ========== MOT DE PASSE ADMIN ========== */
#bloc_mdp {
    background: #2a2a2a;
    border: 1px solid #3a3a3a;
    border-radius: 10px;
    padding: 14px 24px;
    margin: 12px auto;
    display: inline-block;
}

</style>

<script>
// Liste des villes chargées depuis PHP sera injectée ici
var villes = [];

// Charger les villes via fetch au chargement de la page
window.addEventListener('DOMContentLoaded', function() {

    fetch('?get_villes=1')
        .then(function(r) { return r.json(); })
        .then(function(data) { villes = data; });

    var input      = document.getElementById('recherche_ville');
    var suggestions = document.getElementById('suggestions');
    var distCache  = document.getElementById('distance_cachee');
    var villeCache = document.getElementById('ville_cachee');

    if (!input) return;

    input.addEventListener('input', function() {
        var val = input.value.toLowerCase().trim();
        suggestions.innerHTML = '';
        suggestions.style.display = 'none';

        if (val.length < 2) return;

        var filtrees = villes.filter(function(v) {
            return v.nom.toLowerCase().indexOf(val) !== -1;
        });

        if (filtrees.length === 0) return;

        filtrees.forEach(function(v) {
            var div = document.createElement('div');
            div.textContent = v.nom + ' (' + v.distance + ' km de Paris)';
            div.style.padding = '8px 12px';
            div.style.cursor = 'pointer';
            div.style.borderBottom = '1px solid #333';
            div.style.color = 'white';

            div.addEventListener('mouseover', function() {
                div.style.backgroundColor = '#333';
            });
            div.addEventListener('mouseout', function() {
                div.style.backgroundColor = 'transparent';
            });

            div.addEventListener('click', function() {
                input.value       = v.nom;
                distCache.value   = v.distance;
                villeCache.value  = v.nom;
                suggestions.style.display = 'none';
            });

            suggestions.appendChild(div);
        });

        suggestions.style.display = 'block';
    });

    // Fermer les suggestions si on clique ailleurs
    document.addEventListener('click', function(e) {
        if (e.target !== input) {
            suggestions.style.display = 'none';
        }
    });
});

function validerVille() {
    var distCache  = document.getElementById('distance_cachee');
    var villeCache = document.getElementById('ville_cachee');
    var erreur     = document.getElementById('erreur_ville');

    // Vérifier que les champs cachés sont bien remplis (ville sélectionnée dans la liste)
    if (!distCache || !villeCache || villeCache.value === '' || distCache.value === null) {
        if (erreur) erreur.style.display = 'block';
        return false; // Bloque la soumission
    }

    if (erreur) erreur.style.display = 'none';
    return true; // Autorise la soumission
}
</script>

</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar">
    <span class="navbar-logo">🎤 Bad<span>News</span> Concert</span>
    <div class="navbar-actions">
        <button class="btn-nav" onclick="ouvrirModal('utilisateur')">Espace Client</button>
        <button class="btn-nav primary" onclick="ouvrirModal('admin')">Admin</button>
    </div>
</nav>

<!-- ===== MODAL ESPACE ===== -->
<div class="modal-overlay" id="modal-espace">
    <div class="modal-box">
        <button class="modal-close" onclick="fermerModal()">✕</button>

        <!-- Formulaire utilisateur -->
        <div id="modal-utilisateur" style="display:none;">
            <h2 style="margin-bottom:20px;">Espace Client</h2>
            <form method="post">
                <input type="hidden" name="espace" value="utilisateur">
                <input type="submit" value="Accéder →" class="btn-nav primary" style="width:100%;padding:12px;">
            </form>
        </div>

        <!-- Formulaire admin -->
        <div id="modal-admin" style="display:none;">
            <h2 style="margin-bottom:20px;">Espace Admin</h2>
            <form method="post">
                <input type="hidden" name="espace" value="admin">
                <p style="margin-bottom:10px; color:#aaa; font-size:0.9em;">Mot de passe</p>
                <input type="password" name="mdp_admin" placeholder="••••••" style="display:block; margin: 0 auto 16px;">
                <input type="submit" value="Connexion →" class="btn-nav primary" style="width:100%;padding:12px;">
            </form>
        </div>

    </div>
</div>

<!-- ===== HERO ===== -->
<?php if (!$espace): ?>
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <div class="hero-badge">🎵 Service unique en France</div>
        <h1>Bad<span class="accent">News</span><br>Concert</h1>
        <p class="hero-desc">
            Vous avez une mauvaise nouvelle à annoncer ?
            Laissez un groupe de musique professionnel le faire à votre place —
            avec style, émotion et beaucoup de décibels.
            Nous nous déplaçons partout en France.
        </p>
        <button class="hero-cta" onclick="ouvrirModal('utilisateur')">Réserver maintenant</button>
    </div>
    <div class="hero-scroll">↓ Découvrir</div>
</section>
<?php endif; ?>

<div class="main-content">

<hr>

<?php

/* =========================
   ESPACE UTILISATEUR
========================= */

if ($espace == "utilisateur") {

?>

<h2>Espace Utilisateur</h2>

<?php

// ✅ On n'affiche la liste que si on n'a pas encore cliqué sur Réserver
if (!isset($_POST['ouvrir_formulaire']) && !isset($_POST['reserver'])) {

?>

<h2>Choisissez votre groupe</h2>

<div class="conteneur-cartes">

<?php

$groupes = mysqli_query($connexion, "SELECT * FROM groupes");

while ($g = mysqli_fetch_assoc($groupes)) {

?>

<div class="carte">

    <img src="<?php echo htmlspecialchars($g['image']); ?>">

    <h3><?php echo htmlspecialchars($g['nom']); ?></h3>

    <p>Style : <?php echo htmlspecialchars($g['style']); ?></p>

    <p>Tarif de base : <?php echo htmlspecialchars($g['tarif_base']); ?> €</p>

    <form method="post">

        <input type="hidden" name="espace" value="utilisateur">

        <input
            type="hidden"
            name="groupe"
            value="<?php echo (int) $g['id_groupe']; ?>">

        <input
            type="hidden"
            name="ouvrir_formulaire"
            value="oui">

        <input type="submit" value="Réserver">

    </form>

</div>

<?php

}

?>

</div> <!-- fin conteneur-cartes -->

<?php

} // fin du if !isset ouvrir_formulaire

?>

<?php

/* =========================
   FORMULAIRE RESERVATION
========================= */

if (isset($_POST['ouvrir_formulaire'])) {

?>

<hr>

<h2>Finaliser la réservation</h2>

<form method="post" class="form-reservation">

    <input type="hidden" name="espace" value="utilisateur">

    <input
        type="hidden"
        name="groupe"
        value="<?php echo (int) $_POST['groupe']; ?>">

    <p>Nom : <input type="text" name="nom"></p>

    <p>Email : <input type="text" name="email"></p>

    <p>Date : <input type="date" name="date"></p>

    <p>
        Durée :
        <select name="duree">
            <option value="1">1 heure</option>
            <option value="2">2 heures</option>
        </select>
    </p>

    <p>
        Ville de rendez-vous :<br>
        <input
            type="text"
            id="recherche_ville"
            placeholder="Ex: Lyon, Marseille..."
            autocomplete="off"
            style="width:250px;">
        <input type="hidden" name="distance" id="distance_cachee">
        <input type="hidden" name="ville" id="ville_cachee">
        <div id="suggestions" style="
            background:#1a1a1a;
            border:1px solid white;
            width:260px;
            margin:0 auto;
            text-align:left;
            position:absolute;
            z-index:999;
            display:none;">
        </div>
    </p>

    <p>
        Type de mauvaise nouvelle :<br>
        <input type="text" name="type_mauvaise_nouvelle" placeholder="Ex: rupture, licenciement..." style="width:250px;">
    </p>

    <p id="erreur_ville" style="color:red;display:none;">
        ⚠️ Veuillez sélectionner une ville dans la liste.
    </p>

    <input type="submit" name="reserver" value="Confirmer la réservation" onclick="return validerVille();">

</form>

<?php

}

/* =========================
   AJOUT RESERVATION
========================= */

if (isset($_POST['reserver'])) {

    // ✅ CORRECTIF 5 — Validation des champs obligatoires
    $nom      = trim($_POST['nom'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $groupe   = $_POST['groupe'] ?? '';
    $date     = $_POST['date'] ?? '';

    // ✅ CORRECTIF 2 — Cast explicite pour éviter les erreurs de calcul
    $duree                  = (int) ($_POST['duree'] ?? 1);
    $distance               = (float) ($_POST['distance'] ?? 0);
    $ville                  = trim($_POST['ville'] ?? '');
    $type_mauvaise_nouvelle = trim($_POST['type_mauvaise_nouvelle'] ?? '');

    // ✅ CORRECTIF 6 — Validation de distance (pas de valeur négative)
    if ($distance < 0) {
        $distance = 0;
    }

    if (empty($nom) || empty($email) || empty($date) || empty($groupe) || empty($ville) || $distance < 0) {

        echo "<p class='erreur'>⚠️ Veuillez remplir tous les champs obligatoires, y compris la ville de rendez-vous.</p>";

    } else {

        // ✅ CORRECTIF 3 — Requête préparée pour éviter les injections SQL
        // AJOUT CLIENT
        $stmt = mysqli_prepare($connexion, "INSERT INTO clients(nom, email) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $nom, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $id_client = mysqli_insert_id($connexion);

        // RECUP TARIF
        $stmt2 = mysqli_prepare($connexion, "SELECT tarif_base FROM groupes WHERE id_groupe = ?");
        mysqli_stmt_bind_param($stmt2, "i", $groupe);
        mysqli_stmt_execute($stmt2);
        $result = mysqli_stmt_get_result($stmt2);
        $tarif  = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt2);

        // ✅ CORRECTIF 1 & 2 — Calcul du prix avec des valeurs proprement castées
        $prix = ($tarif['tarif_base'] * $duree) + ($distance * 2);

        // AJOUT RESERVATION
        $stmt3 = mysqli_prepare(
            $connexion,
            "INSERT INTO reservations (date_reservation, duree, distance, prix_total, id_client, id_groupe, type_mauvaise_nouvelle)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt3, "siidiis", $date, $duree, $distance, $prix, $id_client, $groupe, $type_mauvaise_nouvelle);
        mysqli_stmt_execute($stmt3);
        mysqli_stmt_close($stmt3);

        echo "
        <div style='
            background: #222;
            border: 1px solid #2e2e2e;
            border-top: 4px solid #e74c3c;
            border-radius: 14px;
            padding: 35px 40px;
            max-width: 480px;
            margin: 30px auto;
            box-shadow: 0 8px 30px rgba(0,0,0,0.4);
            text-align: center;
        '>
            <div style='font-size: 3em; margin-bottom: 15px;'>🎤</div>
            <h2 style='color:#fff; font-family:Rajdhani,sans-serif; font-size:1.6em; letter-spacing:2px; margin-bottom:10px;'>
                Merci pour votre réservation !
            </h2>
            <p style='color:#aaa; font-size:0.95em; margin-bottom:20px;'>
                Votre groupe se déplacera jusqu'à <strong style='color:#e74c3c;'>" . htmlspecialchars($ville) . "</strong>
                pour vous annoncer votre mauvaise nouvelle le <strong style='color:#e74c3c;'>" . htmlspecialchars($date) . "</strong>.
            </p>
            <div style='
                background:#2a2a2a;
                border-radius:10px;
                padding: 16px 24px;
                display:inline-block;
                margin-bottom: 20px;
            '>
                <span style='color:#777; font-size:0.8em; text-transform:uppercase; letter-spacing:1px;'>Total à régler</span><br>
                <span style='color:#e74c3c; font-size:2em; font-family:Rajdhani,sans-serif; font-weight:700;'>" . number_format($prix, 2) . " €</span>
            </div>
            <p style='color:#666; font-size:0.82em;'>
                Un email de confirmation sera envoyé à <strong style='color:#aaa;'>" . htmlspecialchars($email) . "</strong>
            </p>
        </div>
        ";
    }
}

}

/* =========================
   ESPACE ADMIN
========================= */

if ($espace == "admin") {

    $mdp_admin = $_POST['mdp_admin'] ?? '';

    if ($mdp_admin !== 'admin') {

        echo "<p style='color:red; font-weight:bold;'>❌ Mot de passe incorrect. Accès refusé.</p>";

    } else {

?>

<!-- ===== BANNIERE ADMIN ===== -->
<div style="
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #1a1a1a 0%, #2a0a0a 100%);
    border-bottom: 2px solid #c0392b;
    padding: 50px 40px 40px;
    text-align: center;
    margin-bottom: 35px;
">
    <!-- Cercles décoratifs -->
    <div style="
        position: absolute; top: -40px; right: -40px;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(192,57,43,0.08);
        pointer-events: none;
    "></div>
    <div style="
        position: absolute; bottom: -60px; left: -30px;
        width: 160px; height: 160px;
        border-radius: 50%;
        background: rgba(192,57,43,0.05);
        pointer-events: none;
    "></div>

    <div style="position: relative; z-index: 1;">
        <div style="
            display: inline-block;
            background: rgba(192,57,43,0.15);
            border: 1px solid rgba(192,57,43,0.35);
            color: #e74c3c;
            font-size: 0.75em;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            padding: 5px 16px;
            border-radius: 20px;
            margin-bottom: 18px;
        ">🔒 Accès sécurisé</div>

        <h2 style="
            font-family: 'Rajdhani', sans-serif;
            font-size: 2.4em;
            font-weight: 700;
            color: #fff;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 12px;
        ">Bienvenue, <span style="color:#e74c3c;">Administrateur</span></h2>

        <p style="
            color: #888;
            font-size: 0.92em;
            max-width: 480px;
            margin: 0 auto;
            line-height: 1.7;
        ">
            Vous avez accès au tableau de bord complet de BadNews Concert.<br>
            Gérez les réservations et suivez vos performances en temps réel.
        </p>

        <div style="
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 22px;
            flex-wrap: wrap;
        ">
            <?php
            $nb = mysqli_fetch_assoc(mysqli_query($connexion, "SELECT COUNT(*) AS total FROM reservations"));
            $nb_mois = mysqli_fetch_assoc(mysqli_query($connexion, "SELECT COUNT(*) AS total FROM reservations WHERE DATE_FORMAT(date_reservation, '%Y-%m') = '".date('Y-m')."'"));
            ?>
            <div style="background:#222; border:1px solid #2e2e2e; border-radius:10px; padding:14px 24px;">
                <div style="font-family:'Rajdhani',sans-serif; font-size:1.8em; color:#e74c3c; font-weight:700;"><?php echo $nb['total']; ?></div>
                <div style="font-size:0.75em; color:#666; text-transform:uppercase; letter-spacing:1px;">Réservations totales</div>
            </div>
            <div style="background:#222; border:1px solid #2e2e2e; border-radius:10px; padding:14px 24px;">
                <div style="font-family:'Rajdhani',sans-serif; font-size:1.8em; color:#e74c3c; font-weight:700;"><?php echo $nb_mois['total']; ?></div>
                <div style="font-size:0.75em; color:#666; text-transform:uppercase; letter-spacing:1px;">Ce mois-ci</div>
            </div>
            <div style="background:#222; border:1px solid #2e2e2e; border-radius:10px; padding:14px 24px;">
                <div style="font-family:'Rajdhani',sans-serif; font-size:1.8em; color:#e74c3c; font-weight:700;"><?php echo date('d/m/Y'); ?></div>
                <div style="font-size:0.75em; color:#666; text-transform:uppercase; letter-spacing:1px;">Date du jour</div>
            </div>
        </div>
    </div>
</div>

<h3>Liste des réservations</h3>

<?php

$res = mysqli_query(
    $connexion,
    "SELECT reservations.*,
     clients.nom,
     groupes.nom AS groupe_nom
     FROM reservations
     JOIN clients ON reservations.id_client = clients.id_client
     JOIN groupes ON reservations.id_groupe = groupes.id_groupe"
);

echo "<table class='tableau-admin'>";
echo "<tr><th>Client</th><th>Groupe</th><th>Date</th><th>Durée</th><th>Prix</th></tr>";
while ($r = mysqli_fetch_assoc($res)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($r['nom']) . "</td>";
    echo "<td>" . htmlspecialchars($r['groupe_nom']) . "</td>";
    echo "<td>" . htmlspecialchars($r['date_reservation']) . "</td>";
    echo "<td>" . $r['duree'] . "h</td>";
    echo "<td>" . number_format($r['prix_total'], 2) . " €</td>";
    echo "</tr>";
}
echo "</table>";

?>

<?php

$ca         = mysqli_query($connexion, "SELECT SUM(prix_total) AS total FROM reservations");
$total      = mysqli_fetch_assoc($ca);

$mois_actuel = date('Y-m');
$ca_mois    = mysqli_query($connexion, "SELECT SUM(prix_total) AS total_mois FROM reservations WHERE DATE_FORMAT(date_reservation, '%Y-%m') = '$mois_actuel'");
$total_mois = mysqli_fetch_assoc($ca_mois);

$duree_moy  = mysqli_query($connexion, "SELECT AVG(duree) AS moyenne FROM reservations");
$moy        = mysqli_fetch_assoc($duree_moy);
$moyenne    = round($moy['moyenne'] ?? 0, 1);

?>

<div class="admin-stats">

    <div class="stat-card">
        <div class="stat-valeur"><?php echo number_format($total['total'] ?? 0, 2); ?> €</div>
        <div class="stat-label">Chiffre d'affaires total</div>
    </div>

    <div class="stat-card">
        <div class="stat-valeur"><?php echo number_format($total_mois['total_mois'] ?? 0, 2); ?> €</div>
        <div class="stat-label">CA — <?php echo date('F Y'); ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-valeur"><?php echo $moyenne; ?>h</div>
        <div class="stat-label">Durée moyenne des prestations</div>
    </div>

</div>

<?php

if ($moyenne == 0) {
    echo "<p style='color:#666;font-size:13px;'>Aucune prestation enregistrée.</p>";
} elseif ($moyenne < 1.5) {
    echo "<p style='color:#888;font-size:13px;'>Les prestations sont plutôt courtes.</p>";
} else {
    echo "<p style='color:#888;font-size:13px;'>Les prestations sont plutôt longues.</p>";
}

/* =========================
   ACTIONS ADMIN
   (traitement avant affichage)
========================= */

// --- SUPPRESSION GROUPE ---
if (isset($_POST['supprimer_groupe'])) {
    $id_suppr = (int) $_POST['id_groupe_suppr'];
    $stmt_s = mysqli_prepare($connexion, "DELETE FROM groupes WHERE id_groupe = ?");
    mysqli_stmt_bind_param($stmt_s, "i", $id_suppr);
    mysqli_stmt_execute($stmt_s);
    mysqli_stmt_close($stmt_s);
    echo "<p class='succes'>✅ Groupe supprimé avec succès.</p>";
}

// --- MODIFICATION TARIF ---
if (isset($_POST['modifier_tarif'])) {
    $id_modif  = (int) $_POST['id_groupe_modif'];
    $nouveau_tarif = (float) $_POST['nouveau_tarif'];
    $stmt_m = mysqli_prepare($connexion, "UPDATE groupes SET tarif_base = ? WHERE id_groupe = ?");
    mysqli_stmt_bind_param($stmt_m, "di", $nouveau_tarif, $id_modif);
    mysqli_stmt_execute($stmt_m);
    mysqli_stmt_close($stmt_m);
    echo "<p class='succes'>✅ Tarif mis à jour avec succès.</p>";
}

// --- AJOUT GROUPE ---
if (isset($_POST['ajouter_groupe'])) {
    $new_nom   = trim($_POST['new_nom']);
    $new_style = trim($_POST['new_style']);
    $new_tarif = (float) $_POST['new_tarif'];
    $new_image = trim($_POST['new_image']);

    if (empty($new_nom) || empty($new_style) || $new_tarif <= 0) {
        echo "<p class='erreur'>⚠️ Veuillez remplir tous les champs pour ajouter un groupe.</p>";
    } else {
        $stmt_a = mysqli_prepare($connexion, "INSERT INTO groupes (nom, style, tarif_base, image) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt_a, "ssds", $new_nom, $new_style, $new_tarif, $new_image);
        mysqli_stmt_execute($stmt_a);
        mysqli_stmt_close($stmt_a);
        echo "<p class='succes'>✅ Groupe ajouté avec succès.</p>";
    }
}

?>

<!-- ===== LISTE DES CLIENTS ===== -->
<h3>Liste des clients</h3>

<?php

$clients_list = mysqli_query($connexion, "SELECT clients.*, COUNT(reservations.id_reservation) AS nb_reservations FROM clients LEFT JOIN reservations ON clients.id_client = reservations.id_client GROUP BY clients.id_client ORDER BY clients.id_client DESC");

echo "<table class='tableau-admin'>";
echo "<tr><th>ID</th><th>Nom</th><th>Email</th><th>Nb réservations</th></tr>";
while ($c = mysqli_fetch_assoc($clients_list)) {
    echo "<tr>";
    echo "<td>" . $c['id_client'] . "</td>";
    echo "<td>" . htmlspecialchars($c['nom']) . "</td>";
    echo "<td>" . htmlspecialchars($c['email']) . "</td>";
    echo "<td>" . $c['nb_reservations'] . "</td>";
    echo "</tr>";
}
echo "</table>";

?>

<!-- ===== RESERVATIONS PAR CLIENT ===== -->
<h3>Réservations par client</h3>

<form method="post" style="margin: 15px 0;">
    <input type="hidden" name="espace" value="admin">
    <input type="hidden" name="mdp_admin" value="admin">
    <input type="hidden" name="filtrer_client" value="1">
    <input type="text" name="nom_filtre" placeholder="Rechercher un client..." value="<?php echo htmlspecialchars($_POST['nom_filtre'] ?? ''); ?>">
    <input type="submit" value="Rechercher">
</form>

<?php

if (isset($_POST['filtrer_client']) && !empty($_POST['nom_filtre'])) {
    $nom_filtre = trim($_POST['nom_filtre']);
    $stmt_f = mysqli_prepare($connexion,
        "SELECT reservations.*, clients.nom, groupes.nom AS groupe_nom
         FROM reservations
         JOIN clients ON reservations.id_client = clients.id_client
         JOIN groupes ON reservations.id_groupe = groupes.id_groupe
         WHERE clients.nom LIKE ?"
    );
    $like = "%" . $nom_filtre . "%";
    mysqli_stmt_bind_param($stmt_f, "s", $like);
    mysqli_stmt_execute($stmt_f);
    $res_filtre = mysqli_stmt_get_result($stmt_f);
    mysqli_stmt_close($stmt_f);

    echo "<table class='tableau-admin'>";
    echo "<tr><th>Client</th><th>Groupe</th><th>Date</th><th>Durée</th><th>Prix</th></tr>";
    $count = 0;
    while ($rf = mysqli_fetch_assoc($res_filtre)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($rf['nom']) . "</td>";
        echo "<td>" . htmlspecialchars($rf['groupe_nom']) . "</td>";
        echo "<td>" . htmlspecialchars($rf['date_reservation']) . "</td>";
        echo "<td>" . $rf['duree'] . "h</td>";
        echo "<td>" . number_format($rf['prix_total'], 2) . " €</td>";
        echo "</tr>";
        $count++;
    }
    echo "</table>";
    if ($count === 0) {
        echo "<p style='color:#888;'>Aucune réservation trouvée pour ce client.</p>";
    }
}

?>

<!-- ===== GESTION DES GROUPES ===== -->
<h3>Gestion des groupes</h3>

<?php

$groupes_admin = mysqli_query($connexion, "SELECT * FROM groupes ORDER BY id_groupe ASC");

echo "<table class='tableau-admin'>";
echo "<tr><th>ID</th><th>Nom</th><th>Style</th><th>Tarif</th><th>Modifier tarif</th><th>Supprimer</th></tr>";

while ($ga = mysqli_fetch_assoc($groupes_admin)) {
    echo "<tr>";
    echo "<td>" . $ga['id_groupe'] . "</td>";
    echo "<td>" . htmlspecialchars($ga['nom']) . "</td>";
    echo "<td>" . htmlspecialchars($ga['style']) . "</td>";
    echo "<td>" . number_format($ga['tarif_base'], 2) . " €</td>";

    // Formulaire modifier tarif
    echo "<td>
        <form method='post' style='display:inline;'>
            <input type='hidden' name='espace' value='admin'>
            <input type='hidden' name='mdp_admin' value='admin'>
            <input type='hidden' name='id_groupe_modif' value='" . $ga['id_groupe'] . "'>
            <input type='number' name='nouveau_tarif' value='" . $ga['tarif_base'] . "' step='0.01' min='0' style='width:90px; padding:5px;'>
            <input type='submit' name='modifier_tarif' value='✏️ Modifier' style='padding:5px 10px; font-size:0.8em;'>
        </form>
    </td>";

    // Formulaire supprimer
    echo "<td>
        <form method='post' style='display:inline;' onsubmit='return confirm(\'Supprimer ce groupe ?\');'>
            <input type='hidden' name='espace' value='admin'>
            <input type='hidden' name='mdp_admin' value='admin'>
            <input type='hidden' name='id_groupe_suppr' value='" . $ga['id_groupe'] . "'>
            <input type='submit' name='supprimer_groupe' value='Supprimer' style='padding:5px 10px; font-size:0.8em; background:#8b0000;'>
        </form>
    </td>";

    echo "</tr>";
}

echo "</table>";

?>

<!-- ===== AJOUTER UN GROUPE ===== -->
<h3>Ajouter un groupe</h3>

<form method="post" class="form-reservation" style="text-align:left; max-width:420px;">

    <input type="hidden" name="espace" value="admin">
    <input type="hidden" name="mdp_admin" value="admin">

    <p>Nom du groupe :<br>
        <input type="text" name="new_nom" placeholder="Ex: Les Brise-Cœurs">
    </p>

    <p>Style musical :<br>
        <input type="text" name="new_style" placeholder="Ex: Rock, Jazz...">
    </p>

    <p>Tarif de base (€) :<br>
        <input type="number" name="new_tarif" placeholder="Ex: 150" min="0" step="0.01">
    </p>

    <p>Nom du fichier image :<br>
        <input type="text" name="new_image" placeholder="Ex: mongroupe.jpg">
    </p>

    <input type="submit" name="ajouter_groupe" value="➕ Ajouter le groupe">

</form>

<?php

    } // fin else mot de passe correct

} // fin if espace admin

?>

</div><!-- fin main-content -->

<script>
function ouvrirModal(espace) {
    document.getElementById('modal-espace').classList.add('active');
    document.getElementById('modal-utilisateur').style.display = (espace === 'utilisateur') ? 'block' : 'none';
    document.getElementById('modal-admin').style.display = (espace === 'admin') ? 'block' : 'none';
}
function fermerModal() {
    document.getElementById('modal-espace').classList.remove('active');
}
document.getElementById('modal-espace').addEventListener('click', function(e) {
    if (e.target === this) fermerModal();
});
</script>

</body>
</html>
