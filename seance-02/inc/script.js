const button = document.getElementById("themeToggle");
function modifiertheme() {
    const html = document.documentElement;
    const isDark = html.getAttribute("data-bs-theme") === "dark";

    html.setAttribute("data-bs-theme", isDark ? "light" : "dark");
    button.textContent = isDark ? " Mode sombre" : "Mode clair";
}
button.addEventListener("click", modifiertheme);