/**
 * Format Utilities
 * Number, date, currency, and string formatting helpers
 */

/**
 * Number formatting
 */
export const number = {
    /**
     * Format number with locale
     * @param {number} value - Number to format
     * @param {Object} options - Intl.NumberFormat options
     * @param {string} locale - Locale string
     * @returns {string}
     */
    format(value, options = {}, locale = 'fr-FR') {
        if (value === null || value === undefined || isNaN(value)) {
            return '—';
        }
        return new Intl.NumberFormat(locale, options).format(value);
    },

    /**
     * Format as integer
     * @param {number} value - Number to format
     * @param {string} locale - Locale string
     * @returns {string}
     */
    integer(value, locale = 'fr-FR') {
        return this.format(value, { minimumFractionDigits: 0, maximumFractionDigits: 0 }, locale);
    },

    /**
     * Format as decimal with fixed precision
     * @param {number} value - Number to format
     * @param {number} decimals - Number of decimals
     * @param {string} locale - Locale string
     * @returns {string}
     */
    decimal(value, decimals = 2, locale = 'fr-FR') {
        return this.format(value, {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        }, locale);
    },

    /**
     * Format as percentage
     * @param {number} value - Number to format (0.1 = 10%)
     * @param {number} decimals - Number of decimals
     * @param {string} locale - Locale string
     * @returns {string}
     */
    percent(value, decimals = 1, locale = 'fr-FR') {
        return this.format(value, {
            style: 'percent',
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        }, locale);
    },

    /**
     * Format compact notation (1K, 1M, etc.)
     * @param {number} value - Number to format
     * @param {string} locale - Locale string
     * @returns {string}
     */
    compact(value, locale = 'fr-FR') {
        return this.format(value, { notation: 'compact', maximumFractionDigits: 1 }, locale);
    },

    /**
     * Parse formatted number string back to number
     * @param {string} value - Formatted number string
     * @param {string} locale - Locale string
     * @returns {number}
     */
    parse(value, locale = 'fr-FR') {
        const formatter = new Intl.NumberFormat(locale);
        const parts = formatter.formatToParts(12345.67);
        const decimalSeparator = parts.find(p => p.type === 'decimal')?.value || '.';
        const groupSeparator = parts.find(p => p.type === 'group')?.value || ',';

        const cleaned = value
            .replace(new RegExp(`\\${groupSeparator}`, 'g'), '')
            .replace(decimalSeparator, '.');

        return parseFloat(cleaned);
    },
};

/**
 * Currency formatting
 */
export const currency = {
    /**
     * Format currency
     * @param {number} value - Amount
     * @param {string} currency - Currency code (default: XOF)
     * @param {string} locale - Locale string
     * @param {Object} options - Additional Intl.NumberFormat options
     * @returns {string}
     */
    format(value, currency = 'XOF', locale = 'fr-FR', options = {}) {
        if (value === null || value === undefined || isNaN(value)) {
            return '—';
        }
        return new Intl.NumberFormat(locale, {
            style: 'currency',
            currency,
            minimumFractionDigits: currency === 'XOF' ? 0 : 2,
            maximumFractionDigits: currency === 'XOF' ? 0 : 2,
            ...options,
        }).format(value);
    },

    /**
     * Format XOF (FCFA) - no decimals
     * @param {number} value - Amount
     * @returns {string}
     */
    xof(value) {
        return this.format(value, 'XOF', 'fr-FR');
    },

    /**
     * Format EUR - with decimals
     * @param {number} value - Amount
     * @returns {string}
     */
    eur(value) {
        return this.format(value, 'EUR', 'fr-FR');
    },

    /**
     * Format USD - with decimals
     * @param {number} value - Amount
     * @returns {string}
     */
    usd(value) {
        return this.format(value, 'USD', 'en-US');
    },
};

/**
 * Date formatting
 */
export const date = {
    /**
     * Format date
     * @param {Date|string|number} value - Date value
     * @param {Object} options - Intl.DateTimeFormat options
     * @param {string} locale - Locale string
     * @returns {string}
     */
    format(value, options = {}, locale = 'fr-FR') {
        if (!value) return '—';
        const date = value instanceof Date ? value : new Date(value);
        if (isNaN(date.getTime())) return '—';
        return new Intl.DateTimeFormat(locale, options).format(date);
    },

    /**
     * Short date (DD/MM/YYYY)
     * @param {Date|string|number} value - Date value
     * @param {string} locale - Locale string
     * @returns {string}
     */
    short(value, locale = 'fr-FR') {
        return this.format(value, { day: '2-digit', month: '2-digit', year: 'numeric' }, locale);
    },

    /**
     * Long date (DD MMMM YYYY)
     * @param {Date|string|number} value - Date value
     * @param {string} locale - Locale string
     * @returns {string}
     */
    long(value, locale = 'fr-FR') {
        return this.format(value, { day: '2-digit', month: 'long', year: 'numeric' }, locale);
    },

    /**
     * Date with time (DD/MM/YYYY HH:mm)
     * @param {Date|string|number} value - Date value
     * @param {string} locale - Locale string
     * @returns {string}
     */
    datetime(value, locale = 'fr-FR') {
        return this.format(value, {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        }, locale);
    },

    /**
     * Time only (HH:mm)
     * @param {Date|string|number} value - Date value
     * @param {string} locale - Locale string
     * @returns {string}
     */
    time(value, locale = 'fr-FR') {
        return this.format(value, { hour: '2-digit', minute: '2-digit' }, locale);
    },

    /**
     * Relative time (il y a 5 min, hier, etc.)
     * @param {Date|string|number} value - Date value
     * @param {string} locale - Locale string
     * @returns {string}
     */
    relative(value, locale = 'fr-FR') {
        if (!value) return '—';
        const date = value instanceof Date ? value : new Date(value);
        if (isNaN(date.getTime())) return '—';

        const rtf = new Intl.RelativeTimeFormat(locale, { numeric: 'auto' });
        const now = new Date();
        const diffMs = date.getTime() - now.getTime();
        const diffSec = Math.round(diffMs / 1000);
        const diffMin = Math.round(diffSec / 60);
        const diffHour = Math.round(diffMin / 60);
        const diffDay = Math.round(diffHour / 24);

        if (Math.abs(diffSec) < 60) return rtf.format(diffSec, 'second');
        if (Math.abs(diffMin) < 60) return rtf.format(diffMin, 'minute');
        if (Math.abs(diffHour) < 24) return rtf.format(diffHour, 'hour');
        if (Math.abs(diffDay) < 30) return rtf.format(diffDay, 'day');
        if (Math.abs(diffDay) < 365) return rtf.format(Math.round(diffDay / 30), 'month');
        return rtf.format(Math.round(diffDay / 365), 'year');
    },

    /**
     * Format for input[type="date"] (YYYY-MM-DD)
     * @param {Date|string|number} value - Date value
     * @returns {string}
     */
    input(value) {
        if (!value) return '';
        const date = value instanceof Date ? value : new Date(value);
        if (isNaN(date.getTime())) return '';
        return date.toISOString().split('T')[0];
    },

    /**
     * Format for input[type="datetime-local"] (YYYY-MM-DDTHH:mm)
     * @param {Date|string|number} value - Date value
     * @returns {string}
     */
    datetimeInput(value) {
        if (!value) return '';
        const date = value instanceof Date ? value : new Date(value);
        if (isNaN(date.getTime())) return '';
        return date.toISOString().slice(0, 16);
    },
};

/**
 * String formatting
 */
export const string = {
    /**
     * Truncate string with ellipsis
     * @param {string} value - String to truncate
     * @param {number} length - Max length
     * @param {string} suffix - Suffix to add
     * @returns {string}
     */
    truncate(value, length = 50, suffix = '…') {
        if (!value) return '';
        if (value.length <= length) return value;
        return value.slice(0, length - suffix.length) + suffix;
    },

    /**
     * Capitalize first letter
     * @param {string} value - String
     * @returns {string}
     */
    capitalize(value) {
        if (!value) return '';
        return value.charAt(0).toUpperCase() + value.slice(1).toLowerCase();
    },

    /**
     * Capitalize each word
     * @param {string} value - String
     * @returns {string}
     */
    titleCase(value) {
        if (!value) return '';
        return value
            .toLowerCase()
            .split(' ')
            .map(word => word.charAt(0).toUpperCase() + word.slice(1))
            .join(' ');
    },

    /**
     * Convert to slug
     * @param {string} value - String
     * @returns {string}
     */
    slug(value) {
        if (!value) return '';
        return value
            .toLowerCase()
            .normalize('NFD')
            .replace(/[̀-ͯ]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/(^-|-$)/g, '');
    },

    /**
     * Mask string (for phone, card numbers, etc.)
     * @param {string} value - String
     * @param {number} visibleStart - Visible chars at start
     * @param {number} visibleEnd - Visible chars at end
     * @param {string} maskChar - Mask character
     * @returns {string}
     */
    mask(value, visibleStart = 3, visibleEnd = 2, maskChar = '•') {
        if (!value) return '';
        if (value.length <= visibleStart + visibleEnd) return value;
        const start = value.slice(0, visibleStart);
        const end = value.slice(-visibleEnd);
        const masked = maskChar.repeat(value.length - visibleStart - visibleEnd);
        return start + masked + end;
    },

    /**
     * Format phone number (French format)
     * @param {string} value - Phone number
     * @returns {string}
     */
    phone(value) {
        if (!value) return '';
        const cleaned = value.replace(/\D/g, '');
        if (cleaned.length === 10) {
            return cleaned.replace(/(\d{2})(\d{2})(\d{2})(\d{2})(\d{2})/, '$1 $2 $3 $4 $5');
        }
        return value;
    },

    /**
     * Format SIRET/SIREN
     * @param {string} value - SIRET/SIREN
     * @returns {string}
     */
    siret(value) {
        if (!value) return '';
        const cleaned = value.replace(/\D/g, '');
        if (cleaned.length === 14) {
            return cleaned.replace(/(\d{3})(\d{3})(\d{3})(\d{5})/, '$1 $2 $3 $4');
        }
        if (cleaned.length === 9) {
            return cleaned.replace(/(\d{3})(\d{3})(\d{3})/, '$1 $2 $3');
        }
        return value;
    },

    /**
     * Pluralize word based on count
     * @param {number} count - Count
     * @param {string} singular - Singular form
     * @param {string} plural - Plural form (optional, adds 's' by default)
     * @returns {string}
     */
    pluralize(count, singular, plural = null) {
        if (count <= 1) return singular;
        return plural || singular + 's';
    },
};

/**
 * File size formatting
 */
export const fileSize = {
    /**
     * Format bytes to human readable
     * @param {number} bytes - Bytes
     * @param {number} decimals - Decimals
     * @returns {string}
     */
    format(bytes, decimals = 1) {
        if (bytes === 0) return '0 Octet';
        if (!bytes || bytes < 0) return '—';

        const k = 1024;
        const sizes = ['Octets', 'Ko', 'Mo', 'Go', 'To'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));

        return parseFloat((bytes / Math.pow(k, i)).toFixed(decimals)) + ' ' + sizes[i];
    },
};

/**
 * Status/State formatting
 */
export const status = {
    /**
     * Get badge class for stock status
     * @param {number} qty - Current quantity
     * @param {number} minQty - Minimum quantity
     * @param {number} maxQty - Maximum quantity
     * @returns {string}
     */
    stock(qty, minQty, maxQty) {
        if (qty <= 0) return 'badge-status-rupture';
        if (qty <= minQty) return 'badge-status-faible';
        if (maxQty && qty >= maxQty) return 'badge-status-surplus';
        return 'badge-status-normal';
    },

    /**
     * Get badge class for payment status
     * @param {string} status - Payment status
     * @returns {string}
     */
    payment(status) {
        const map = {
            paye: 'badge-status-paye',
            partiel: 'badge-status-partiel',
            impaye: 'badge-status-impaye',
        };
        return map[status] || 'badge-secondary';
    },

    /**
     * Get badge class for document status
     * @param {string} status - Document status
     * @returns {string}
     */
    document(status) {
        const map = {
            brouillon: 'badge-status-brouillon',
            en_attente: 'badge-status-en_attente',
            validee: 'badge-status-validee',
            annulee: 'badge-status-annulee',
        };
        return map[status] || 'badge-secondary';
    },

    /**
     * Get badge class for due date
     * @param {Date|string} dueDate - Due date
     * @returns {string}
     */
    dueDate(dueDate) {
        if (!dueDate) return 'badge-secondary';
        const due = dueDate instanceof Date ? dueDate : new Date(dueDate);
        const now = new Date();
        now.setHours(0, 0, 0, 0);
        const diff = Math.ceil((due - now) / (1000 * 60 * 60 * 24));

        if (diff < 0) return 'badge-danger';
        if (diff <= 7) return 'badge-warning';
        return 'badge-success';
    },
};

export default {
    number,
    currency,
    date,
    string,
    fileSize,
    status,
};