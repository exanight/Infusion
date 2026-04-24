/* INFUSION - JS principal */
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
var cart=[];
function toggleMenu(){document.getElementById('nav-menu').classList.toggle('open')}
function toggleFaq(b){var o=b.nextElementSibling.classList.contains('open');document.querySelectorAll('.faq-answer').forEach(function(a){a.classList.remove('open')});if(!o)b.nextElementSibling.classList.add('open')}
function filterProducts(c){document.querySelectorAll('.filter-btn').forEach(function(b){b.classList.remove('active')});event.target.classList.add('active');document.querySelectorAll('.product-card').forEach(function(p){p.style.display=(c==='tous'||p.dataset.category===c)?'block':'none'})}
function updateCartCount(){var n=0;cart.forEach(function(i){n+=i.qty});document.querySelectorAll('#cart-count').forEach(function(e){e.textContent=n})}
function addToCart(id,q){q=q||1;var f=cart.find(function(i){return i.id===id});if(f){f.qty+=q}else{var p=PRODUCTS.find(function(x){return x.id===id});if(p)cart.push({id:p.id,name:p.name,price:p.price,qty:q})}updateCartCount()}
function removeFromCart(id){cart=cart.filter(function(i){return i.id!==id});updateCartCount()}
function updateLivraison(){var v=document.getElementById('livraison').value,b=document.getElementById('boutique-choice'),s=document.getElementById('price-summary');if(b)b.style.display=v==='gratuit'?'block':'none';if(s&&v){s.style.display='block';document.getElementById('frais-livraison').textContent=(v==='express'?'9,90':v==='standard'?'4,90':'0,00')}}
function showTab(t){document.querySelectorAll('.auth-tab').forEach(function(e){e.classList.remove('active')});document.querySelectorAll('.auth-form').forEach(function(e){e.classList.remove('active')});event.target.classList.add('active');document.getElementById('form-'+t).classList.add('active')}
document.addEventListener('DOMContentLoaded',updateCartCount);
