export const $ = id => document.getElementById(id);

export function fmt(value, digits = 2) {
    return value == null ? '—' : Number(value).toLocaleString('pt-BR', { minimumFractionDigits: digits, maximumFractionDigits: digits });
}

export const money = value => value == null ? '—' : `R$ ${fmt(value)}`;
export const divide = (a, b) => b > 0 ? a / b : null;
export const displayDate = value => value ? value.split('-').reverse().join('/') : '';
export const escapeHtml = value => String(value).replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));

export function normalizeDate(value) {
    if (!value || /^(null|<null>|\?)$/i.test(value)) return '';
    if (/^\d{4}-\d{2}-\d{2}/.test(value)) return value.slice(0, 10);
    if (/^\d{2}\/\d{2}\/\d{4}$/.test(value)) return value.split('/').reverse().join('-');
    throw new Error(`Data inválida: ${value}`);
}

export function parseNumber(value) {
    if (value == null || value === '' || /^(null|<null>|\?)$/i.test(String(value))) return null;
    const text = String(value);
    const parsed = Number(text.includes(',') ? text.replace(/\./g, '').replace(',', '.') : text);
    if (!Number.isFinite(parsed)) throw new Error(`Número inválido: ${value}`);
    return parsed;
}

export function formatUpdateDate(value) {
    if (!value) return '—';
    const match = String(value).match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2}):(\d{2})/);
    return match ? `${match[3]}/${match[2]}/${match[1]} às ${match[4]}:${match[5]}:${match[6]}` : String(value);
}

export function debounce(fn, delay = 140) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}
