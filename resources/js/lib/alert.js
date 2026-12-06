import Swal from 'sweetalert2';

const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 2500,
    timerProgressBar: true,
});

export function notifySuccess(title) {
    return toast.fire({ icon: 'success', title });
}

export function notifyError(title = 'Terjadi kesalahan, coba lagi.') {
    return toast.fire({ icon: 'error', title });
}

/** Asks before a delete. Resolves to true when the user clicks "Hapus". */
export async function confirmDelete(name) {
    const result = await Swal.fire({
        icon: 'warning',
        title: 'Hapus data?',
        text: `${name} akan dihapus.`,
        showCancelButton: true,
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e11d48',
    });
    return result.isConfirmed;
}

export { Swal };
