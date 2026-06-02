document.getElementById("search-btn").addEventListener("click", function () {

    console.count('search validation fired');
    // ===== エラー初期化 =====
    const errorBirthday = document.getElementById("error-search-birthday");
    errorBirthday.textContent = "";

    // ===== 値取得 =====
    let birthdayFrom = document.getElementById("search-birthday-from").value;
    let birthdayTo   = document.getElementById("search-birthday-to").value;

    // ===== 8桁なら自動でハイフン付与 =====
    const eightDigitRegex = /^\d{8}$/;

    if (birthdayFrom && eightDigitRegex.test(birthdayFrom)) {
        birthdayFrom =
            birthdayFrom.slice(0, 4) + "-" +
            birthdayFrom.slice(4, 6) + "-" +
            birthdayFrom.slice(6, 8);
        document.getElementById("search-birthday-from").value = birthdayFrom;
    }

    if (birthdayTo && eightDigitRegex.test(birthdayTo)) {
        birthdayTo =
            birthdayTo.slice(0, 4) + "-" +
            birthdayTo.slice(4, 6) + "-" +
            birthdayTo.slice(6, 8);
        document.getElementById("search-birthday-to").value = birthdayTo;
    }

});

document.addEventListener("DOMContentLoaded", function () {
    const flash = document.getElementById("flash-overlay");

    if (flash) {
        setTimeout(() => {
            flash.style.display = "none";
        }, 1500);
    }
});




