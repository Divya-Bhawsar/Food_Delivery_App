document.addEventListener("DOMContentLoaded", function () {
    const upiLink = document.getElementById("upiLink");

    if (upiLink) {
        upiLink.addEventListener("click", function (event) {
            event.preventDefault();
            const upiID = ""; // Apna UPI ID yahan likho
            const amount = 10; // Payment amount
            const note = "Order Payment"; // Payment ka reason

            const upiURL = `ybl://pay?pa=${upiID}&pn=Your+Name&am=${amount}&cu=INR`;
            window.location.href = upiURL; // UPI app open karega
        });
    }
});
