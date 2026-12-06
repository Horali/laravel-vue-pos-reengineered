const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
const dateTime = new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' });

/** 15000 -> "Rp 15.000" */
export function formatRupiah(value) {
    return rupiah.format(Number(value) || 0);
}

/** ISO date string -> "6 Des 2026, 19.30" */
export function formatDateTime(value) {
    return value ? dateTime.format(new Date(value)) : '-';
}

/** imageUrl('products', 'abc.jpg') -> "/images/products/abc.jpg" (or a placeholder when empty) */
export function imageUrl(folder, name) {
    return name ? `/images/${folder}/${encodeURIComponent(name)}` : '/images/logo2.png';
}
