// ================= WISHLIST =================




// Wishlist Count

function updateWishlistCount(){

    let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

    let count = document.getElementById("wishCount");

    if(count){

        count.innerHTML = wishlist.length;

    }

}

updateWishlistCount();




// ================= CART =================

function addToCart(name, price){

    let cart = JSON.parse(localStorage.getItem("cart")) || [];


    let exist = cart.find(item => item.name === name);


    if(exist){

        exist.quantity++;

    }
    else{

        cart.push({

            name:name,
            price:Number(price),
            quantity:1

        });

    }


    localStorage.setItem("cart", JSON.stringify(cart));


    updateCartCount();


    alert(name + " Added To Cart");

}



// Cart Count

function updateCartCount(){

    let cart = JSON.parse(localStorage.getItem("cart")) || [];


    let count = document.getElementById("cartCount");


    if(count){

        count.innerHTML = cart.length;

    }

}


updateCartCount();





// ================= SEARCH PRODUCT =================

// ================= SEARCH PRODUCT =================

function searchProduct(){

    let searchText = document.getElementById("search").value.toLowerCase().trim();

    if(searchText !== ""){

        window.location.href = "products.html?search=" + searchText;

    }

}