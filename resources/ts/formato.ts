// Formato de cifras igual al del servidor: dinero "L. 1,234.50" y cantidades sin ceros de más ("2.5").

const formatoDinero = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
const formatoCantidad = new Intl.NumberFormat('en-US', { maximumFractionDigits: 2 });

export function dinero(valor: number): string {
    return `${valor < 0 ? '-' : ''}L. ${formatoDinero.format(Math.abs(valor))}`;
}

export function cantidad(valor: number): string {
    return formatoCantidad.format(valor);
}

// Texto de un campo a número; lo que no es número cuenta como 0
export function numero(valor: string | undefined): number {
    const n = parseFloat(valor ?? '');
    return Number.isFinite(n) ? n : 0;
}

// Redondeo a centavos, como el servidor
export function centavos(valor: number): number {
    return Math.round(valor * 100) / 100;
}
