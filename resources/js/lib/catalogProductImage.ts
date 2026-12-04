export type CatalogProductImage = {
    sku: string;
    image: string | null;
};

/** Returns the unique image tile assigned to a demo catalog SKU. */
export function catalogProductImageStyle(product: CatalogProductImage) {
    const skuNumber = Number(product.sku.match(/DEMO-(\d+)/)?.[1] ?? 1);
    const tile = Math.max(0, skuNumber - 1);
    const sheet = Math.floor(tile / 16) + 1;
    const tileInSheet = tile % 16;
    const column = tileInSheet % 4;
    const row = Math.floor(tileInSheet / 4);
    const position = (index: number) => `${(index / 3) * 100}%`;

    return {
        backgroundImage: `url('/images/product-catalog-sheet-${String(sheet).padStart(2, '0')}.jpg')`,
        backgroundPosition: `${position(column)} ${position(row)}`,
        backgroundSize: '400% 400%',
    };
}
