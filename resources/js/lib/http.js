import axios from 'axios';

export const TOKEN_KEY = 'pos_token';

/**
 * The one API client for the whole app. Every call goes to /api/v1
 * and sends the login token. A 401 answer sends the user back to the login page.
 */
const http = axios.create({
    baseURL: '/api/v1',
    headers: { Accept: 'application/json' },
});

http.interceptors.request.use((config) => {
    const token = localStorage.getItem(TOKEN_KEY);
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

http.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401 && !error.config.url.endsWith('/auth/login')) {
            localStorage.removeItem(TOKEN_KEY);
            window.location.href = '/login';
        }
        return Promise.reject(error);
    },
);

/** Returns the first message of a Laravel validation error per field: { name: 'The name field is required.' } */
export function validationErrors(error) {
    const errors = error.response?.data?.errors ?? {};
    return Object.fromEntries(Object.entries(errors).map(([field, messages]) => [field, messages[0]]));
}

/** Turns a plain object into FormData for file uploads. Skips null and undefined values. */
export function toFormData(values) {
    const form = new FormData();
    Object.entries(values).forEach(([key, value]) => {
        if (value === null || value === undefined) return;
        form.append(key, typeof value === 'boolean' ? Number(value) : value);
    });
    return form;
}

export default http;
