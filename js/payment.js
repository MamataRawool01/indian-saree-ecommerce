





// Customer Information
document.getElementById("customerName").textContent =
localStorage.getItem("customerName") || "";

document.getElementById("mobile").textContent =
localStorage.getItem("mobile") || "";

document.getElementById("address").textContent =
localStorage.getItem("address") || "";

document.getElementById("total").textContent =
localStorage.getItem("totalAmount") || "0";

function placeOrder() {

    let payment = document.querySelector('input[name="payment"]:checked');

    if (!payment) {
        alert("Please select payment method");
        return;
    }

    alert("Order Placed Successfully!\nPayment Method: " + payment.value);

    localStorage.removeItem("cart");

    window.location.href = "thankyou.html";
}function placeOrder() {

    let paymentMethod = document.querySelector(
        'input[name="payment"]:checked'
    );


    if (paymentMethod == null) {

        alert("Please select payment method");
        return;

    }


    alert("Payment Successful!");

    window.location.href = "payment-success.html";

}