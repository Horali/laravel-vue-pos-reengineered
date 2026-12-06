<script setup>
// <ImageField v-model="form.photo" :error="errors.photo" required />
const model = defineModel({ default: null });
defineProps({ error: { type: String, default: '' }, required: { type: Boolean, default: false }, label: { type: String, default: 'Foto' } });

function pick(event) {
    model.value = event.target.files[0] ?? null;
}
</script>

<template>
    <div>
        <label class="label">{{ label }} <span v-if="required" class="text-rose-600">*</span></label>
        <input type="file" accept="image/*" class="input file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:px-3 file:py-1 file:text-brand-700" @change="pick" />
        <p v-if="error" class="field-error">{{ error }}</p>
    </div>
</template>
