<template>
  <div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-xl font-bold text-gray-800">Create New Invoice</h2>
      <span class="text-sm font-medium px-3 py-1 bg-blue-50 text-blue-700 rounded-full">
        Currency: {{ form.currency }}
      </span>
    </div>

    <div class="space-y-4">
      <div v-for="(item, index) in form.items" :key="index" class="grid grid-cols-12 gap-3 items-center">
        <input v-model="item.description" placeholder="Item description" class="col-span-5 border rounded-lg p-2 text-sm" />
        <input v-model.number="item.quantity" type="number" min="1" placeholder="Qty" class="col-span-2 border rounded-lg p-2 text-sm" />
        <input v-model.number="item.unit_price" type="number" step="0.01" placeholder="Price" class="col-span-2 border rounded-lg p-2 text-sm" />
        <input v-model.number="item.tax_rate" type="number" placeholder="Tax %" class="col-span-2 border rounded-lg p-2 text-sm" />
        <button @click="removeItem(index)" class="col-span-1 text-red-500 hover:text-red-700 text-sm font-bold">✕</button>
      </div>

      <button @click="addItem" class="text-sm text-blue-600 hover:underline font-medium">
        + Add Line Item
      </button>
    </div>

    <div class="mt-8 pt-4 border-t flex justify-end">
      <div class="w-64 space-y-2 text-sm">
        <div class="flex justify-between text-gray-600">
          <span>Subtotal:</span>
          <span>{{ subtotal.toFixed(2) }} {{ form.currency }}</span>
        </div>
        <div class="flex justify-between text-gray-600">
          <span>Tax Total:</span>
          <span>{{ taxTotal.toFixed(2) }} {{ form.currency }}</span>
        </div>
        <div class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t">
          <span>Grand Total:</span>
          <span>{{ grandTotal.toFixed(2) }} {{ form.currency }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, computed } from 'vue';

const form = reactive({
  currency: 'MAD',
  items: [{ description: 'Software Development', quantity: 1, unit_price: 1500, tax_rate: 20 }]
});

const addItem = () => form.items.push({ description: '', quantity: 1, unit_price: 0, tax_rate: 20 });
const removeItem = (index) => { if (form.items.length > 1) form.items.splice(index, 1); };

const subtotal = computed(() => form.items.reduce((sum, i) => sum + (i.quantity * i.unit_price), 0));
const taxTotal = computed(() => form.items.reduce((sum, i) => sum + (i.quantity * i.unit_price * (i.tax_rate / 100)), 0));
const grandTotal = computed(() => subtotal.value + taxTotal.value);
</script>
