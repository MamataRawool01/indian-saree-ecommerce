let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

let wishlistItems = document.getElementById("wishlistItems");


// DISPLAY WISHLIST

function displayWishlist(){

    wishlistItems.innerHTML = "";


    if(wishlist.length === 0){

        wishlistItems.innerHTML = `
        <div class="empty-wishlist">
            <h2>Your Wishlist is Empty ❤️</h2>
        </div>
        `;

        return;
    }



    wishlist.forEach((product,index)=>{


        wishlistItems.innerHTML += `

        <div class="wishlist-card">

            <img src="${product.image}" alt="${product.name}">


            <h3>${product.name}</h3>


            <p>Price: ₹${product.price}</p>



            <button class="buy-btn"
            onclick="buyNow('${product.name}',${product.price})">
                Buy Now
            </button>



            <button class="remove-btn"
            onclick="removeWishlist(${index})">
                Remove
            </button>


        </div>

        `;

    });

}




// REMOVE PRODUCT

function removeWishlist(index){

    wishlist.splice(index,1);


    localStorage.setItem(
        "wishlist",
        JSON.stringify(wishlist)
    );


    displayWishlist();

}




// BUY NOW

function buyNow(name,price){

    localStorage.setItem(
        "buyProduct",
        JSON.stringify({
            name:name,
            price:price
        })
    );


    window.location.href="checkout.html";

}



displayWishlist();