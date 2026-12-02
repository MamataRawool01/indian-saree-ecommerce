let cart = JSON.parse(localStorage.getItem("cart")) || [];


let container = document.getElementById("cartContainer");

let totalItems = document.getElementById("totalItems");

let totalAmount = document.getElementById("totalAmount");



function displayCart(){


    container.innerHTML="";


    let total = 0;

    let items = 0;



    if(cart.length == 0){


        container.innerHTML="<h2>Your Cart is Empty</h2>";

        totalItems.innerHTML=0;

        totalAmount.innerHTML="Total Amount : ₹0";

        return;

    }




    cart.forEach((product,index)=>{


        let subtotal = product.price * product.quantity;


        total += subtotal;

        items += product.quantity;




        container.innerHTML += `


        <div class="cart-card">


            <img src="${product.image}" 
            alt="${product.name}" 
            class="cart-img">



            <h2>${product.name}</h2>


            <p>Price : ₹${product.price}</p>



            <button onclick="changeQuantity(${index},-1)">
                -
            </button>


            Quantity : ${product.quantity}


            <button onclick="changeQuantity(${index},1)">
                +
            </button>



            <p>
            Subtotal : ₹${subtotal}
            </p>



            <button onclick="removeItem(${index})">
                Remove
            </button>



        </div>


        <hr>


        `;


    });



    totalItems.innerHTML = items;


    totalAmount.innerHTML = "Total Amount : ₹" + total;



}







function changeQuantity(index,value){


    cart[index].quantity += value;



    if(cart[index].quantity < 1){

        cart[index].quantity = 1;

    }



    localStorage.setItem("cart",JSON.stringify(cart));


    displayCart();


}







function removeItem(index){


    cart.splice(index,1);



    localStorage.setItem("cart",JSON.stringify(cart));


    displayCart();


}





displayCart();