/* ==========================
   AGRO WEB JAVASCRIPT
========================== */

// Welcome Message

console.log("Agro Web Loaded Successfully");

// Confirmation Before Logout

function confirmLogout()
{
    return confirm(
    "Are you sure you want to logout?"
    );
}

// Add To Cart Alert

function addToCart()
{
    alert(
    "Product Added To Cart Successfully"
    );
}

// Order Confirmation

function orderPlaced()
{
    alert(
    "Your Order Has Been Placed Successfully"
    );
}

// Assistant Message

function assistantMessage()
{
    alert(
    "Assistant is Processing Your Question"
    );
}

// Page Loaded

window.onload=function()
{
    console.log(
    "Welcome To Agro Web"
    );
};

// Smooth Scroll

document.querySelectorAll('a[href^="#"]')
.forEach(anchor => {

anchor.addEventListener('click', function(e){

e.preventDefault();

document.querySelector(
this.getAttribute('href')
).scrollIntoView({

behavior:'smooth'

});

});

});

// Current Date

let today = new Date();

console.log(
"Today's Date: " +
today.toLocaleDateString()
);

// Auto Close Alerts

setTimeout(() => {

let alerts =
document.querySelectorAll('.alert');

alerts.forEach(alert => {

alert.style.display='none';

});

},5000);