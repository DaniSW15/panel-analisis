<script setup>
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    products: Array
});

const search = ref('');

const filteredProducts = computed(() => {
    if (!search.value) return props.products;
    return props.products.filter(product =>
        product.name.toLowerCase().includes(search.value.toLowerCase())
    );
});

const deleteProduct = (id) => {
    if (confirm('¿Estás seguro de eliminar este producto?')) {
        router.delete(`/products/${id}`);
    }
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-6">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">📦 Gestión de Productos</h1>
                <Link :href="route('products.create')"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                + Nuevo Producto
                </Link>
            </div>

            <!-- Buscador -->
            <div class="mb-4">
                <input v-model="search" type="text" placeholder="Buscar productos..."
                    class="w-full md:w-1/3 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- Tabla -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Precio</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="product in filteredProducts" :key="product.id">
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ product.id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium">{{ product.name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 bg-gray-100 rounded-full text-xs">
                                    {{ product.category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">${{ product.price.toFixed(2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="product.stock > 0 ? 'text-green-600' : 'text-red-600'">
                                    {{ product.stock }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 rounded-full text-xs" :class="product.status === 'active'
                                    ? 'bg-green-100 text-green-800'
                                    : 'bg-red-100 text-red-800'">
                                    {{ product.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <Link :href="route('products.edit', product.id)"
                                    class="text-blue-600 hover:text-blue-900 mr-3">
                                Editar
                                </Link>
                                <button @click="deleteProduct(product.id)" class="text-red-600 hover:text-red-900">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                        <tr v-if="filteredProducts.length === 0">
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                No hay productos disponibles
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
