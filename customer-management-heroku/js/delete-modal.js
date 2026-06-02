document.addEventListener("DOMContentLoaded", function () {

    const overlay = document.getElementById("delete-overlay");
    const hiddenInput = document.getElementById("delete-customer-id");
    const cancelBtn = document.getElementById("cancel-delete");
    // console.log(hiddenInput);
    document.querySelectorAll(".btn-delete-trigger").forEach(button => {
        button.addEventListener("click", function () {

            // console.log("押されたID:", this.dataset.id);

            hiddenInput.value = this.dataset.id;
            // console.log(hiddenInput.value);
            overlay.style.display = "flex";
        });
    });

    cancelBtn.addEventListener("click", function () {
        overlay.style.display = "none";
    });

    const flash = document.getElementById("flash-overlay");

    if (flash) {
        setTimeout(() => {
            flash.style.display = "none";
        }, 1500);
    }
});





