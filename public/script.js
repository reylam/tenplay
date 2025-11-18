function updateStatus(status) {
    fetch(window.updateStatusUrl, {
        method: "PUT",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content"),
        },
        body: JSON.stringify({ status: status }),
    }).then((response) => {
        if (!response.ok) {
            console.error("Gagal memperbarui status:", response.status);
        }
    });
}

// Variabel untuk mendeteksi status tab
let isTabActive = true;

// Event listener untuk deteksi perubahan visibilitas tab
document.addEventListener("visibilitychange", function () {
    if (document.hidden) {
        if (isTabActive) {
            console.log("offline");
            updateStatus("offline");
            isTabActive = false;
        }
    } else {
        if (!isTabActive) {
            console.log("online");
            updateStatus("online");
            isTabActive = true;
        }
    }
});

// Kirim heartbeat setiap 10 detik
let heartbeatInterval = setInterval(() => {
    if (isTabActive) {
        console.log("heartbeat: online");
        updateStatus("online");
    }
}, 10000);

// Event listener saat tab atau browser ditutup
window.addEventListener("beforeunload", function () {
    clearInterval(heartbeatInterval);
    console.log("offline");
    updateStatus("offline");
});
