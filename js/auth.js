
async function loginUser(email, password) {
    try {
        const result = await apiFetch("/auth/login", {
            method: "POST",
            body: JSON.stringify({
                email,
                password,
            }),
        });

        // Simpan token dan data pengguna
        localStorage.setItem("token", result.access_token);
        localStorage.setItem("user", JSON.stringify(result.user));
        localStorage.setItem("userRole", result.user.role);

        return result;
    } catch (error) {
        console.error("Login gagal:", error);
        throw error;
    }
}

async function registerUser(name, email, password, passwordConfirmation) {
    try {
        const result = await apiFetch("/auth/register", {
            method: "POST",
            body: JSON.stringify({
                name,
                email,
                password,
                password_confirmation: passwordConfirmation,
            }),
        });

        // Simpan token dan data pengguna
        localStorage.setItem("token", result.access_token);
        localStorage.setItem("user", JSON.stringify(result.user));
        localStorage.setItem("userRole", result.user.role);

        return result;
    } catch (error) {
        console.error("Registrasi gagal:", error);
        throw error;
    }
}

async function getCurrentUser() {
    return await apiFetch("/auth/me", {
        method: "GET",
    });
}

async function logoutUser() {
    try {
        await apiFetch("/auth/logout", {
            method: "POST",
        });
    } finally {
        localStorage.removeItem("token");
        localStorage.removeItem("user");
        localStorage.removeItem("userRole");
    }
}

function isLoggedIn() {
    return Boolean(localStorage.getItem("token"));
}

function getUserRole() {
    return localStorage.getItem("userRole");
}
