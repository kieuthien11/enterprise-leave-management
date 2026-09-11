console.log("menu.js loaded");

const user = JSON.parse(localStorage.getItem("user"));

if (!user) {
    console.log("Không có user");
    window.location.href = "/login";
} else {
    const menu = document.getElementById("sidebar-menu");

    if (menu) {
        const menus = MENU_CONFIG.filter(item =>
            item.roles.includes(user.role)
        );

        menu.innerHTML = menus
            .map(item => `
                <a
                    href="${item.href}"
                    class="hover:text-blue-600"
                >
                    ${item.icon} ${item.label}
                </a>
            `)
            .join("");
    }

    document.getElementById("username").innerText =
            "Chào mừng, " + user.name + " 👋";
}

async function logout() {
    const token = localStorage.getItem("token");
    await fetch("/api/logout", {
        method: "POST",
        headers: {
            Authorization: "Bearer " + token
        }
    });

    localStorage.clear();
    window.location.href = "/login";
}