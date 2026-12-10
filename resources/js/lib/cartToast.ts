import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';

export function addProductToCart(
    productId: number,
    quantity: number,
    name: string,
): void {
    router.post(
        '/cart/items',
        { product_id: productId, quantity },
        {
            preserveScroll: true,
            onSuccess: () => toast.success(`«${name}» добавлен в корзину`),
        },
    );
}
