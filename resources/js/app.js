import "./bootstrap";

import Alpine from "alpinejs";
window.Alpine = Alpine;
Alpine.start();

// small helper to trigger a toast from server-rendered blade
window.showToast = function (message) {
    window.dispatchEvent(new CustomEvent("show-toast", { detail: message }));
};
