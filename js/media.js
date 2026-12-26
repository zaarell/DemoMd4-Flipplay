async function getAllMedia(search = "") {
    const query = search
        ? `?search=${encodeURIComponent(search)}`
        : "";

    return await apiFetch(`/media${query}`, {
        method: "GET",
    });
}

async function getMediaDetail(id) {
    return await apiFetch(`/media/${id}`, {
        method: "GET",
    });
}

// Mengambil koleksi pribadi pengguna
async function getUserCollection(userId) {
    return await apiFetch(`/users/${userId}/collection`, {
        method: "GET",
    });
}

async function addToCollection(userId, mediaId) {
    return await apiFetch(`/users/${userId}/media/${mediaId}`, {
        method: "POST",
    });
}

async function removeFromCollection(userId, mediaId) {
    return await apiFetch(`/users/${userId}/media/${mediaId}`, {
        method: "DELETE",
    });
}
