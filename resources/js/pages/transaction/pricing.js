/*
 * Cart prices shown to the cashier. Same formula as App\Services\CheckoutService::unitPrice,
 * so the total on screen is the total the server saves.
 */
const round2 = (value) => Math.round(value * 100) / 100;

/** The active discount in percent, or 0. */
export function activeDiscount(product) {
    return product.discount?.status ? Number(product.discount.amount) : 0;
}

/** Unit price: the discount comes off the base price, then PPN is added on the discounted price. */
export function unitPrice(product) {
    const discount = activeDiscount(product);
    const net = round2(Number(product.price) * (1 - discount / 100));
    const ppn = round2((net * Number(product.ppn)) / 100);

    return { discount, net, ppn, price: round2(net + ppn) };
}

/** Subtotal of one cart line (unit price with PPN times quantity). */
export function lineTotal(item) {
    return round2(unitPrice(item).price * item.quantity);
}

export function cartTotal(cart) {
    return round2(cart.reduce((sum, item) => sum + lineTotal(item), 0));
}
