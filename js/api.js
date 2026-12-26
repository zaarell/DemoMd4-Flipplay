const API_BASE_URL = "http://127.0.0.1:8000/api";

// mengirim request ke Laravel API
async function apiFetch(endpoint, options = {}) {
    const token = localStorage.getItem("token");

    const headers = {
        Accept: "application/json",
        ...options.headers,
    };

    // Tambahkan token jika tersedia
    if (token) {
        headers.Authorization = `Bearer ${token}`;
    }

    if (options.body && !(options.body instanceof FormData)) {
        headers["Content-Type"] = "application/json";
    }

    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        ...options,
        headers,
    });

    // Ambil respons JSON
    const result = await response.json().catch(() => ({}));

    // Token tidak valid atau kedaluwarsa
    if (response.status === 401 && token) {
        localStorage.removeItem("token");
        localStorage.removeItem("userRole");
        localStorage.removeItem("user");

        window.location.href = "login.html?message=session_expired";
        throw new Error("Sesi berakhir. Silakan login kembali.");
    }

    // Jika request gagal
    if (!response.ok) {
        const error = new Error(
            result.message || "Terjadi kesalahan pada server."
        );

        error.status = response.status;
        error.errors = result.errors || {};

        throw error;
    }

    return result;
}
