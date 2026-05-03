/* INFUSION - JS principal */

// Liste des produits du catalogue (données statiques côté client)
var PRODUCTS = [
    {id:1,name:"Thé Vert Sencha",cat:"vert",origin:"Japon",price:8.90,desc:"Thé vert japonais délicat aux notes végétales."},
    {id:2,name:"Earl Grey Classique",cat:"noir",origin:"Inde",price:7.50,desc:"Thé noir parfumé à la bergamote."},
    {id:3,name:"Rooibos Vanille",cat:"infusion",origin:"Afrique du Sud",price:6.90,desc:"Infusion douce sans théine."},
    {id:4,name:"Thé Blanc Pai Mu Tan",cat:"blanc",origin:"Chine",price:12.50,desc:"Thé blanc délicat aux notes florales."},
    {id:5,name:"Matcha Premium",cat:"vert",origin:"Japon",price:15.90,desc:"Poudre de thé vert haute qualité."},
    {id:6,name:"Darjeeling First Flush",cat:"noir",origin:"Inde",price:11.00,desc:"Le champagne des thés noirs."},
    {id:7,name:"Camomille Miel",cat:"infusion",origin:"France",price:5.90,desc:"Infusion apaisante camomille et miel."},
    {id:8,name:"Gunpowder Menthe",cat:"vert",origin:"Maroc",price:7.90,desc:"Thé à la menthe marocain."},
    {id:9,name:"Aiguilles d'Argent",cat:"blanc",origin:"Chine",price:18.50,desc:"Thé blanc prestigieux."},
    {id:10,name:"Verveine Citronnée",cat:"infusion",origin:"France",price:5.50,desc:"Infusion digestive à la verveine."}
];

// Panier d'achat côté client (vide au départ)
var cart = [];

// Ouvre/ferme le menu de navigation sur mobile (ajoute/retire la classe "ouvert")
function toggleMenu() {
    document.getElementById('nav-menu').classList.toggle('ouvert');
}

// Ouvre/ferme une réponse de la FAQ ; ferme toutes les autres réponses au passage
function toggleFaq(b) {
    var o = b.nextElementSibling.classList.contains('ouvert');
    document.querySelectorAll('.reponse-faq').forEach(function(a){ a.classList.remove('ouvert'); });
    if (!o) b.nextElementSibling.classList.add('ouvert');
}

// Filtre les produits affichés selon la catégorie choisie (vert, noir, blanc, infusion, tous)
function filterProducts(c) {
    // Retire la classe "actif" de tous les boutons de filtre
    document.querySelectorAll('.bouton-filtre').forEach(function(b){ b.classList.remove('actif'); });
    // Active le bouton cliqué
    event.target.classList.add('actif');
    // Affiche uniquement les produits correspondant à la catégorie (ou tous si "tous")
    document.querySelectorAll('.carte-produit').forEach(function(p){
        p.style.display = (c === 'tous' || p.dataset.category === c) ? 'block' : 'none';
    });
}

// Met à jour le compteur d'articles affiché dans l'icône panier
function updateCartCount() {
    var n = 0;
    cart.forEach(function(i){ n += i.qty; });
    document.querySelectorAll('#cart-count').forEach(function(e){ e.textContent = n; });
}

// Ajoute un produit au panier (ou incrémente sa quantité s'il y est déjà)
function addToCart(id, q) {
    q = q || 1;
    // Cherche si le produit est déjà dans le panier
    var f = cart.find(function(i){ return i.id === id; });
    if (f) {
        // Déjà présent : on augmente la quantité
        f.qty += q;
    } else {
        // Absent : on cherche le produit dans la liste et on l'ajoute au panier
        var p = PRODUCTS.find(function(x){ return x.id === id; });
        if (p) cart.push({id:p.id, name:p.name, price:p.price, qty:q});
    }
    updateCartCount();
}

// Retire un produit du panier en filtrant sur son id
function removeFromCart(id) {
    cart = cart.filter(function(i){ return i.id !== id; });
    updateCartCount();
}

// Met à jour l'affichage des frais de livraison et des options selon le mode choisi
function updateLivraison() {
    var v = document.getElementById('livraison').value,
        b = document.getElementById('boutique-choice'),
        s = document.getElementById('price-summary');
    // Affiche le choix de boutique uniquement pour le retrait gratuit
    if (b) b.style.display = v === 'gratuit' ? 'block' : 'none';
    // Affiche le récapitulatif des prix et met à jour le montant des frais
    if (s && v) {
        s.style.display = 'block';
        document.getElementById('frais-livraison').textContent =
            (v === 'express' ? '9,90' : v === 'standard' ? '4,90' : '0,00');
    }
}

// Change l'onglet actif (connexion / inscription) sur la page compte
function showTab(t) {
    // Désactive tous les onglets et formulaires
    document.querySelectorAll('.onglet-auth').forEach(function(e){ e.classList.remove('actif'); });
    document.querySelectorAll('.formulaire-auth').forEach(function(e){ e.classList.remove('actif'); });
    // Active l'onglet cliqué et son formulaire correspondant
    event.target.classList.add('actif');
    document.getElementById('form-' + t).classList.add('actif');
}

// Initialise le compteur du panier dès que la page est chargée
document.addEventListener('DOMContentLoaded', updateCartCount);
