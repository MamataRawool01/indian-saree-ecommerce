// ================= PRODUCT FILTER =================

function filterSelection(category) {

    let cards = document.getElementsByClassName("card");

    for (let i = 0; i < cards.length; i++) {

        if (category == "all") {

            cards[i].style.display = "block";

        } 
        else if (cards[i].classList.contains(category)) {

            cards[i].style.display = "block";

        } 
        else {

            cards[i].style.display = "none";

        }

    }

}

filterSelection("all");




// ================= LOGIN CHECK =================
function checkLogin(type,id,isLogin)
{


    if(isLogin == "false")
    {
        alert("Please Login First");
        window.location.href="login.php";
        return;
    }



    if(type=="cart")
    {
        window.location.href="add-cart.php?id="+id;
    }



    if(type=="buy")
    {
        window.location.href="checkout.php?id="+id;
    }


}




// ================= ADD TO CART =================

function addToCart(productName, price){

    let cart = JSON.parse(localStorage.getItem("cart")) || [];


    let existing = cart.find(product => product.name == productName);


    if(existing){

        existing.quantity += 1;

    }
    else{

        cart.push({

            name: productName,

            price: Number(price),

            quantity: 1

        });

    }


    localStorage.setItem("cart", JSON.stringify(cart));


    alert(productName + " Added To Cart");

}




// ================= BUY NOW =================

function buyNow(productName, price){

    let cart = [];


    cart.push({

        name: productName,

        price: Number(price),

        quantity: 1

    });


    localStorage.setItem("cart", JSON.stringify(cart));


    window.location.href="checkout.html";

}




// ================= ADD TO WISHLIST =================
// ================= ADD TO WISHLIST =================
function addToWishlist(id, login)
{

    if(login=="false")
    {
        alert("Please Login First");
        window.location.href="login.php";
        return;
    }


    window.location.href="wishlist.php?add="+id;

}