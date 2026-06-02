document.getElementById("submit-btn").addEventListener("click", function (e) {
    e.preventDefault();
    // console.log("validation js loaded");
    // alert("JS LOADED");

    // ===== エラー初期化 =====
    document.getElementById("error-kanji").textContent = "";
    document.getElementById("error-kana").textContent = "";
    document.getElementById("error-mail").textContent = "";
    document.getElementById("error-phone").textContent = "";
    document.getElementById("error-gender").textContent = "";
    document.getElementById("error-birthday").textContent = "";
    document.getElementById("error-company").textContent = "";

    let hasError = false;

    // ===== 値取得 =====
    const nameKanji = document.getElementById("name-kanji").value;
    const nameKana = document.getElementById("name-kana").value;
    const email = document.getElementById("email").value;
    const phone = document.getElementById("phone_number").value;
    const birthday = document.getElementById("birthday").value;
    const company = document.getElementById("company").value;

    const gender = document.getElementsByName("gender");
    let genderChecked = false;
    for(let i = 0; i < gender.length; i++){
        if(gender[i].checked){
            genderChecked = true;
            break;
        }
    }
    // console.log(genderChecked);

    // ===== 氏名（漢字） =====
    if (nameKanji === "") {
        document.getElementById("error-kanji").textContent =
            "※姓名（漢字）を入力してください。";
        hasError = true;
    } else if (nameKanji.length < 2) {
        document.getElementById("error-kanji").textContent =
            "※姓名（漢字）は2文字以上で入力してください。";
        hasError = true;
    }

    // ===== 氏名（カナ） =====
    if (nameKana === "") {
        document.getElementById("error-kana").textContent =
            "※姓名（カナ）を入力してください。";
        hasError = true;
    } else if (nameKana.length < 2) {
        document.getElementById("error-kana").textContent =
            "※姓名（カナ）は2文字以上で入力してください。";
        hasError = true;
    }

    // ===== メールアドレス =====
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "") {
        document.getElementById("error-mail").textContent =
            "※メールアドレスを入力してください。";
        hasError = true;
    } else if (!emailRegex.test(email)) {
        document.getElementById("error-mail").textContent =
            "※メールアドレスの形式が正しくありません。";
        hasError = true;
    }

    // ===== 電話番号 =====
    const phoneRegex = /^\d{10,11}$/;

    if (phone === "") {
        document.getElementById("error-phone").textContent =
            "※電話番号を入力してください。";
        hasError = true;

    } else if (phone.includes("-")) {
        document.getElementById("error-phone").textContent =
            "※電話番号はハイフンなしで入力してください。";
        hasError = true;

    } else if (!phoneRegex.test(phone)) {
        document.getElementById("error-phone").textContent =
            "※電話番号は数字10桁または11桁で入力してください。";
        hasError = true;
    }


    // ===== 性別 =====
    if (genderChecked == false) {
        document.getElementById("error-gender").textContent =
            "※性別を選択してください。";
        hasError = true;
    }

// ===== 生年月日 =====

// 8桁（YYYYMMDD）なら自動でハイフン付与
    const eightDigitRegex = /^\d{8}$/;
    let birthdayValue = birthday;

    if (birthdayValue && eightDigitRegex.test(birthdayValue)) {
    birthdayValue =
        birthdayValue.slice(0, 4) + "-" +
        birthdayValue.slice(4, 6) + "-" +
        birthdayValue.slice(6, 8);

    document.getElementById("birthday").value = birthdayValue;
    }

    // YYYY-MM-DD の形式
    const birthdayRegex = /^(\d{4})-(\d{2})-(\d{2})$/;

    function isValidYMD(ymd) {
    const m = ymd.match(/^(\d{4})-(\d{2})-(\d{2})$/);
    if (!m) return false;

    const y  = Number(m[1]);
    const mo = Number(m[2]);
    const d  = Number(m[3]);

    if (mo < 1 || mo > 12) return false;

    const dt = new Date(y, mo - 1, d);

    // 存在しない日付チェック
    if (
        dt.getFullYear() !== y ||
        dt.getMonth() !== mo - 1 ||
        dt.getDate() !== d
    ) {
        return false;
    }

    // ===== 未来日チェック追加 =====
    const today = new Date();
    today.setHours(0, 0, 0, 0); // 今日の0時に揃える

    if (dt > today) {
        return false;
    }

    return true;
    }

    if (birthdayValue === "") {
    document.getElementById("error-birthday").textContent =
        "※生年月日を入力してください。";
    hasError = true;

    } else if (!birthdayRegex.test(birthdayValue)) {
    document.getElementById("error-birthday").textContent =
        "※生年月日はYYYY-MM-DD形式で入力してください。";
    hasError = true;

    } else {
    if (!isValidYMD(birthdayValue)) {
        document.getElementById("error-birthday").textContent =
        "※存在しない日付です。";
        hasError = true;
    }
    }

    // ===== 所属会社 =====
    if (company === "disabled") {
        document.getElementById("error-company").textContent =
            "※所属会社を選択してください。";
        hasError = true;
    }

    // ===== エラーなし->止めてたフォーム送信を再開=====
    if (!hasError) {
        // console.log("エラーなし！");
    e.target.closest("form").submit();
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