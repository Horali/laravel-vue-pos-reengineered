import { onMounted, reactive, ref, watch } from 'vue';
import http, { toFormData, validationErrors } from '@/lib/http';
import { confirmDelete, notifyError, notifySuccess } from '@/lib/alert';

/**
 * List + search + pagination + create/update/delete for one master data resource.
 * `path` is the API path, for example 'category'. `empty()` gives a blank form object.
 * `afterSave(saved)` (optional) runs after a create or update with the saved record.
 */
export function useResource(path, label, empty, { afterSave } = {}) {
    const items = ref([]);
    const meta = ref(null);
    const search = ref('');
    const page = ref(1);
    const loading = ref(false);

    const modalOpen = ref(false);
    const editingId = ref(null);
    const form = reactive(empty());
    const errors = ref({});
    const saving = ref(false);

    async function load() {
        loading.value = true;
        try {
            const { data } = await http.get(path, { params: { search: search.value, page: page.value } });
            items.value = data.data;
            meta.value = data;
        } catch {
            notifyError('Data gagal dimuat.');
        } finally {
            loading.value = false;
        }
    }

    watch(search, () => {
        page.value = 1;
        load();
    });
    watch(page, load);
    onMounted(load);

    function openCreate() {
        editingId.value = null;
        Object.assign(form, empty());
        errors.value = {};
        modalOpen.value = true;
    }

    /** Fills the form from the API (show), so the modal never uses stale list data. */
    async function openEdit(id) {
        try {
            const { data } = await http.get(`${path}/${id}`);
            editingId.value = id;
            const blank = empty();
            // Take only the form fields from the API answer (it has more, like id and category).
            Object.keys(blank).forEach((key) => (blank[key] = data[key] ?? blank[key]));
            Object.assign(form, blank, { photo: null });
            errors.value = {};
            modalOpen.value = true;
        } catch {
            notifyError('Data tidak ditemukan.');
        }
    }

    async function save() {
        saving.value = true;
        errors.value = {};
        try {
            const url = editingId.value ? `${path}/${editingId.value}` : path;
            const { data } = await http.post(url, toFormData(form));
            modalOpen.value = false;
            notifySuccess(`${label} disimpan.`);
            await Promise.all([load(), afterSave?.(data)]);
        } catch (error) {
            if (error.response?.status === 422) {
                errors.value = validationErrors(error);
            } else {
                notifyError();
            }
        } finally {
            saving.value = false;
        }
    }

    async function remove(item) {
        if (!(await confirmDelete(item.name))) return;
        try {
            await http.delete(`${path}/${item.id}`);
            notifySuccess(`${label} dihapus.`);
            if (items.value.length === 1 && page.value > 1) page.value--;
            else await load();
        } catch (error) {
            notifyError(error.response?.data?.message);
        }
    }

    return { items, meta, search, page, loading, modalOpen, editingId, form, errors, saving, load, openCreate, openEdit, save, remove };
}
