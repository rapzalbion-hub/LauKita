export function showDashboardToast(message, type = 'success') {
    window.dispatchEvent(
        new CustomEvent('dashboard-toast', {
            detail: { message, type },
        })
    );
}

export async function postChecklistJson(url, payload = {}) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify(payload),
    });

    if (!response.ok) {
        let errorMessage = 'Gagal menyimpan perubahan. Silakan coba lagi.';
        try {
            const errData = await response.json();
            if (errData?.message) {
                errorMessage = errData.message;
            }
        } catch {
            // keep default error message
        }
        throw new Error(errorMessage);
    }

    return response.json();
}

export function registerChecklistHelpers() {
    window.showDashboardToast = showDashboardToast;
    window.postChecklistJson = postChecklistJson;
}
