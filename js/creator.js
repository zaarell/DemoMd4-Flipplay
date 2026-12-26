
// Menambahkan media baru
async function createMedia(formData) {
    return await apiFetch("/creator/media", {
        method: "POST",
        body: formData,
    });
}

// Mengubah media
async function updateMedia(id, formData) {
    formData.append("_method", "PATCH");

    return await apiFetch(`/creator/media/${id}`, {
        method: "POST",
        body: formData,
    });
}

// Menghapus media
async function deleteMedia(id) {
    return await apiFetch(`/creator/media/${id}`, {
        method: "DELETE",
    });
}
