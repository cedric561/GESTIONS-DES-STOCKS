/**
 * Event Utilities
 * Custom event system and pub/sub pattern for component communication
 */

// Global event bus for cross-component communication
class EventBus {
    constructor() {
        this.events = new Map();
        this.onceEvents = new Map();
    }

    /**
     * Subscribe to an event
     * @param {string} event - Event name
     * @param {Function} handler - Event handler
     * @returns {Function} Unsubscribe function
     */
    on(event, handler) {
        if (!this.events.has(event)) {
            this.events.set(event, new Set());
        }
        this.events.get(event).add(handler);

        return () => this.off(event, handler);
    }

    /**
     * Subscribe to an event once
     * @param {string} event - Event name
     * @param {Function} handler - Event handler
     * @returns {Promise} Promise that resolves when event fires
     */
    once(event, handler) {
        return new Promise((resolve) => {
            const onceHandler = (...args) => {
                this.off(event, onceHandler);
                if (handler) handler(...args);
                resolve(args[0]);
            };
            this.on(event, onceHandler);
        });
    }

    /**
     * Unsubscribe from an event
     * @param {string} event - Event name
     * @param {Function} handler - Event handler
     */
    off(event, handler) {
        if (this.events.has(event)) {
            this.events.get(event).delete(handler);
            if (this.events.get(event).size === 0) {
                this.events.delete(event);
            }
        }
    }

    /**
     * Emit an event
     * @param {string} event - Event name
     * @param {...*} args - Arguments to pass to handlers
     * @returns {boolean} Whether event had listeners
     */
    emit(event, ...args) {
        if (!this.events.has(event)) {
            return false;
        }

        this.events.get(event).forEach(handler => {
            try {
                handler(...args);
            } catch (error) {
                console.error(`Error in event handler for ${event}:`, error);
            }
        });

        return true;
    }

    /**
     * Emit event asynchronously
     * @param {string} event - Event name
     * @param {...*} args - Arguments
     * @returns {Promise<void>}
     */
    async emitAsync(event, ...args) {
        if (!this.events.has(event)) {
            return;
        }

        const promises = Array.from(this.events.get(event)).map(handler => {
            try {
                const result = handler(...args);
                return result instanceof Promise ? result : Promise.resolve(result);
            } catch (error) {
                console.error(`Error in async event handler for ${event}:`, error);
                return Promise.resolve();
            }
        });

        await Promise.all(promises);
    }

    /**
     * Clear all listeners for an event
     * @param {string} event - Event name
     */
    clear(event) {
        if (event) {
            this.events.delete(event);
        } else {
            this.events.clear();
        }
    }

    /**
     * Get listener count for an event
     * @param {string} event - Event name
     * @returns {number}
     */
    listenerCount(event) {
        return this.events.has(event) ? this.events.get(event).size : 0;
    }
}

// Singleton event bus instance
export const eventBus = new EventBus();

/**
 * Custom Event Target for component-specific events
 */
export class ComponentEventTarget extends EventTarget {
    constructor() {
        super();
    }

    /**
     * Emit a custom event
     * @param {string} type - Event type
     * @param {*} detail - Event detail
     * @param {Object} options - Event options
     * @returns {boolean}
     */
    emit(type, detail, options = {}) {
        const event = new CustomEvent(type, {
            detail,
            bubbles: options.bubbles ?? true,
            cancelable: options.cancelable ?? true,
            composed: options.composed ?? true,
        });
        return this.dispatchEvent(event);
    }

    /**
     * Listen for event once
     * @param {string} type - Event type
     * @returns {Promise<*>}
     */
    once(type) {
        return new Promise(resolve => {
            const handler = (event) => {
                this.removeEventListener(type, handler);
                resolve(event.detail);
            };
            this.addEventListener(type, handler, { once: true });
        });
    }
}

/**
 * DOM Event utilities
 */
export const domEvents = {
    /**
     * Add event listener with automatic cleanup on element removal
     * @param {Element} element - Target element
     * @param {string} event - Event name
     * @param {Function} handler - Event handler
     * @param {Object} options - Event options
     * @returns {Function} Cleanup function
     */
    on(element, event, handler, options = {}) {
        element.addEventListener(event, handler, options);

        // Auto-cleanup when element is removed
        const observer = new MutationObserver((mutations) => {
            for (const mutation of mutations) {
                if (mutation.type === 'childList') {
                    mutation.removedNodes.forEach(node => {
                        if (node === element || node.contains(element)) {
                            element.removeEventListener(event, handler, options);
                            observer.disconnect();
                        }
                    });
                }
            }
        });

        observer.observe(document.body, { childList: true, subtree: true });

        return () => {
            element.removeEventListener(event, handler, options);
            observer.disconnect();
        };
    },

    /**
     * Delegate event to children matching selector
     * @param {Element} parent - Parent element
     * @param {string} selector - Child selector
     * @param {string} event - Event name
     * @param {Function} handler - Event handler
     * @param {Object} options - Event options
     * @returns {Function} Cleanup function
     */
    delegate(parent, selector, event, handler, options = {}) {
        const handleEvent = (e) => {
            const target = e.target.closest(selector);
            if (target && parent.contains(target)) {
                handler.call(target, e);
            }
        };

        parent.addEventListener(event, handleEvent, options);
        return () => parent.removeEventListener(event, handleEvent, options);
    },

    /**
     * Trigger native event on element
     * @param {Element} element - Target element
     * @param {string} event - Event name
     * @param {*} detail - Event detail for CustomEvent
     */
    trigger(element, event, detail = null) {
        const eventType = detail !== null ? 'CustomEvent' : 'Event';
        const evt = new window[eventType](event, {
            bubbles: true,
            cancelable: true,
            detail,
        });
        element.dispatchEvent(evt);
    },

    /**
     * Prevent default and stop propagation
     * @param {Event} event - Event object
     */
    stop(event) {
        event.preventDefault();
        event.stopPropagation();
    },

    /**
     * Stop propagation only
     * @param {Event} event - Event object
     */
    stopPropagation(event) {
        event.stopPropagation();
    },

    /**
     * Prevent default only
     * @param {Event} event - Event object
     */
    preventDefault(event) {
        event.preventDefault();
    },
};

/**
 * Keyboard event utilities
 */
export const keyboard = {
    /**
     * Check if key is Enter or Space
     * @param {KeyboardEvent} event - Keyboard event
     * @returns {boolean}
     */
    isActivationKey(event) {
        return event.key === 'Enter' || event.key === ' ' || event.key === 'Spacebar';
    },

    /**
     * Check if key is Escape
     * @param {KeyboardEvent} event - Keyboard event
     * @returns {boolean}
     */
    isEscapeKey(event) {
        return event.key === 'Escape' || event.key === 'Esc';
    },

    /**
     * Check if key is Tab
     * @param {KeyboardEvent} event - Keyboard event
     * @returns {boolean}
     */
    isTabKey(event) {
        return event.key === 'Tab';
    },

    /**
     * Check if key is Arrow key
     * @param {KeyboardEvent} event - Keyboard event
     * @returns {boolean}
     */
    isArrowKey(event) {
        return ['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'].includes(event.key);
    },

    /**
     * Check if modifier key is pressed
     * @param {KeyboardEvent} event - Keyboard event
     * @param {string} modifier - Modifier key ('ctrl', 'shift', 'alt', 'meta')
     * @returns {boolean}
     */
    hasModifier(event, modifier) {
        const modMap = {
            ctrl: 'ctrlKey',
            shift: 'shiftKey',
            alt: 'altKey',
            meta: 'metaKey',
        };
        return event[modMap[modifier]] ?? false;
    },

    /**
     * Trap focus within element
     * @param {Element} element - Container element
     * @returns {Function} Cleanup function
     */
    trapFocus(element) {
        const focusableElements = element.querySelectorAll(
            'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
        );

        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        const handleTab = (e) => {
            if (!keyboard.isTabKey(e)) return;

            if (e.shiftKey) {
                if (document.activeElement === firstElement) {
                    e.preventDefault();
                    lastElement.focus();
                }
            } else {
                if (document.activeElement === lastElement) {
                    e.preventDefault();
                    firstElement.focus();
                }
            }
        };

        element.addEventListener('keydown', handleTab);
        firstElement?.focus();

        return () => {
            element.removeEventListener('keydown', handleTab);
        };
    },
};

/**
 * Form event utilities
 */
export const formEvents = {
    /**
     * Handle form submission with validation
     * @param {HTMLFormElement} form - Form element
     * @param {Function} onSubmit - Submit handler
     * @returns {Function} Cleanup function
     */
    onSubmit(form, onSubmit) {
        const handler = async (e) => {
            e.preventDefault();

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            try {
                await onSubmit(data, form);
            } catch (error) {
                console.error('Form submission error:', error);
            }
        };

        form.addEventListener('submit', handler);
        return () => form.removeEventListener('submit', handler);
    },

    /**
     * Listen for input changes with debounce
     * @param {Element} input - Input element
     * @param {Function} handler - Change handler
     * @param {number} delay - Debounce delay in ms
     * @returns {Function} Cleanup function
     */
    onChange(input, handler, delay = 300) {
        let timeoutId = null;

        const handleInput = (e) => {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => handler(e.target.value, e), delay);
        };

        input.addEventListener('input', handleInput);
        return () => {
            input.removeEventListener('input', handleInput);
            clearTimeout(timeoutId);
        };
    },

    /**
     * Listen for blur event
     * @param {Element} input - Input element
     * @param {Function} handler - Blur handler
     * @returns {Function} Cleanup function
     */
    onBlur(input, handler) {
        const handleBlur = (e) => handler(e.target.value, e);
        input.addEventListener('blur', handleBlur);
        return () => input.removeEventListener('blur', handleBlur);
    },
};

export default {
    eventBus,
    ComponentEventTarget,
    domEvents,
    keyboard,
    formEvents,
};