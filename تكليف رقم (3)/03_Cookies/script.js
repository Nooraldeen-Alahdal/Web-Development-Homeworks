// دالة مساعدة لإنشاء كوكي مع مدة صلاحية بالثواني
function setCookie(name, value, maxAgeSeconds) {
    document.cookie = `${encodeURIComponent(name)}=${encodeURIComponent(value)}; max-age=${maxAgeSeconds}; path=/`;
}

// دالة مساعدة لقراءة قيمة كوكي محدد بالاسم
function getCookie(name) {
    const cookies = document.cookie.split("; ");
    for (let item of cookies) {
        const [key, val] = item.split("=");
        if (decodeURIComponent(key) === name) {
            return decodeURIComponent(val);
        }
    }
    return null;
}

// حفظ القيم وتطبيق الثيم
function savePreferences() {
    const user = document.getElementById("username").value.trim() || "زائر";
    const theme = document.getElementById("themeSelect").value;
    setCookie("user_name", user, 30);   // ينتهي بعد 30 ثانية
    setCookie("site_theme", theme, 30); // ينتهي بعد 30 ثانية
    applyTheme();
    showCookies();
}

// حذف الكوكي بتعيين max-age=0
function deleteCookies() {
    setCookie("user_name", "", 0);
    setCookie("site_theme", "", 0);
    setCookie("demo_track_info", "", 0);
    applyTheme();
    showCookies();
}

// قراءة الكوكيز وتطبيق التنسيق
function applyTheme() {
    const theme = getCookie("site_theme");
    if (theme === "dark") {
        document.body.style.background = "#222831";
    } else {
        document.body.style.background = "#f4f6f8";
    }
}

function showCookies() {
    const output = document.getElementById("cookieOutput");
    if (document.cookie !== "") {
        output.textContent = document.cookie;
    } else {
        output.textContent = "لا توجد كوكيز (إما لم تُحفظ أو انتهت مدتها)";
    }
}

function cookieRiskDemo() {
    const currentTime = new Date().toLocaleTimeString();
    const screenSize = screen.width + "x" + screen.height;
    const browserLang = navigator.language;
    const pageUrl = window.location.href;

    const infoValue = "Time=" + currentTime + " | Screen=" + screenSize + " | Lang=" + browserLang + " | URL=" + pageUrl;
    setCookie("demo_track_info", infoValue, 30);

    const output = document.getElementById("cookieOutput");
    if (output !== null) {
        output.textContent =
            document.cookie + "\n\n" +
            "- الوقت: " + currentTime + "\n" +
            "- مقاس الشاشة: " + screenSize + "\n" +
            "- لغة المتصفح: " + browserLang + "\n" +
            "- الرابط الحالي: " + pageUrl + "\n\n" +
            "الرسالة: لا تقبل الكوكيز عشوائياً في أي موقع؛ فالكوكي قد يُستغل في التتبع أو سرقة الجلسة إذا لم يُحمَ جيداً.";
    } else {
        showCookies();
    }
}

applyTheme();
showCookies();
