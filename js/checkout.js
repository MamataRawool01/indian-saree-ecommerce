function selectAddress(addressId)
{
    let radio = document.getElementById("address_" + addressId);

    if (!radio) {
        return;
    }

    radio.checked = true;

    let cards = document.querySelectorAll(".address-card");

    cards.forEach(function(card) {
        card.classList.remove("selected-address");
    });

    let selectedCard = radio.closest(".address-card");

    if (selectedCard) {
        selectedCard.classList.add("selected-address");
    }
}


function goPayment()
{
    let selectedAddress = document.querySelector(
        'input[name="address_id"]:checked'
    );

    if (!selectedAddress)
    {
        alert("Please select a delivery address.");
        return false;
    }

    let form = document.getElementById("checkoutForm");

    if (!form)
    {
        alert("Checkout form not found.");
        return false;
    }

    form.submit();
}
