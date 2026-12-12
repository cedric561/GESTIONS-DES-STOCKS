/**
 * DOM Utility Functions
 * Vanilla JavaScript helpers for common DOM operations
 */

/**
 * Query selector shortcut
 * @param {string} selector - CSS selector
 * @param {Element} context - Context element (default: document)
 * @returns {Element|null}
 */
export function $(selector, context = document) {
    return context.querySelector(selector);
}

/**
 * Query selector all shortcut
 * @param {string} selector - CSS selector
 * @param {Element} context - Context element (default: document)
 * @returns {NodeList}
 */
export function $$(selector, context = document) {
    return context.querySelectorAll(selector);
}

/**
 * Create element with attributes and children
 * @param {string} tag - HTML tag name
 * @param {Object} attrs - Attributes object
 * @param {Array|string|Element} children - Child elements or text
 * @returns {Element}
 */
export function createElement(tag, attrs = {}, children = []) {
    const element = document.createElement(tag);

    Object.entries(attrs).forEach(([key, value]) => {
        if (key === 'class') {
            element.className = value;
        } else if (key === 'dataset') {
            Object.entries(value).forEach(([dataKey, dataValue]) => {
                element.dataset[dataKey] = dataValue;
            });
        } else if (key.startsWith('on') && typeof value === 'function') {
            element.addEventListener(key.slice(2).toLowerCase(), value);
        } else {
            element.setAttribute(key, value);
        }
    });

    const childArray = Array.isArray(children) ? children : [children];
    childArray.forEach(child => {
        if (child instanceof Node) {
            element.appendChild(child);
        } else if (typeof child === 'string') {
            element.appendChild(document.createTextNode(child));
        }
    });

    return element;
}

/**
 * Add event listener with automatic cleanup
 * @param {Element} element - Target element
 * @param {string} event - Event name
 * @param {Function} handler - Event handler
 * @param {Object} options - Event options
 * @returns {Function} Cleanup function
 */
export function on(element, event, handler, options = {}) {
    element.addEventListener(event, handler, options);
    return () => element.removeEventListener(event, handler, options);
}

/**
 * Delegate event listener
 * @param {Element} parent - Parent element
 * @param {string} selector - Child selector
 * @param {string} event - Event name
 * @param {Function} handler - Event handler
 * @returns {Function} Cleanup function
 */
export function delegate(parent, selector, event, handler) {
    const handleEvent = (e) => {
        const target = e.target.closest(selector);
        if (target && parent.contains(target)) {
            handler.call(target, e);
        }
    };
    parent.addEventListener(event, handleEvent);
    return () => parent.removeEventListener(event, handleEvent);
}

/**
 * Toggle class on element
 * @param {Element} element - Target element
 * @param {string} className - Class name
 * @param {boolean} force - Force add/remove
 * @returns {boolean} Whether class is now present
 */
export function toggleClass(element, className, force) {
    return element.classList.toggle(className, force);
}

/**
 * Add class(es) to element
 * @param {Element} element - Target element
 * @param {...string} classes - Class names
 */
export function addClass(element, ...classes) {
    element.classList.add(...classes);
}

/**
 * Remove class(es) from element
 * @param {Element} element - Target element
 * @param {...string} classes - Class names
 */
export function removeClass(element, ...classes) {
    element.classList.remove(...classes);
}

/**
 * Check if element has class
 * @param {Element} element - Target element
 * @param {string} className - Class name
 * @returns {boolean}
 */
export function hasClass(element, className) {
    return element.classList.contains(className);
}

/**
 * Set element attributes
 * @param {Element} element - Target element
 * @param {Object} attrs - Attributes object
 */
export function setAttributes(element, attrs) {
    Object.entries(attrs).forEach(([key, value]) => {
        if (value === null || value === undefined || value === false) {
            element.removeAttribute(key);
        } else {
            element.setAttribute(key, value);
        }
    });
}

/**
 * Get element data attributes
 * @param {Element} element - Target element
 * @returns {Object}
 */
export function getData(element) {
    return { ...element.dataset };
}

/**
 * Set element HTML content safely
 * @param {Element} element - Target element
 * @param {string} html - HTML string
 */
export function setHTML(element, html) {
    element.innerHTML = html;
}

/**
 * Set element text content
 * @param {Element} element - Target element
 * @param {string} text - Text content
 */
export function setText(element, text) {
    element.textContent = text;
}

/**
 * Append children to element
 * @param {Element} parent - Parent element
 * @param {...(Element|string)} children - Children to append
 */
export function append(parent, ...children) {
    children.forEach(child => {
        if (child instanceof Node) {
            parent.appendChild(child);
        } else if (typeof child === 'string') {
            parent.appendChild(document.createTextNode(child));
        }
    });
}

/**
 * Prepend children to element
 * @param {Element} parent - Parent element
 * @param {...(Element|string)} children - Children to prepend
 */
export function prepend(parent, ...children) {
    children.reverse().forEach(child => {
        if (child instanceof Node) {
            parent.prepend(child);
        } else if (typeof child === 'string') {
            parent.prepend(document.createTextNode(child));
        }
    });
}

/**
 * Remove element from DOM
 * @param {Element} element - Element to remove
 */
export function remove(element) {
    element.remove();
}

/**
 * Empty element content
 * @param {Element} element - Element to empty
 */
export function empty(element) {
    element.innerHTML = '';
}

/**
 * Find closest parent matching selector
 * @param {Element} element - Starting element
 * @param {string} selector - CSS selector
 * @returns {Element|null}
 */
export function closest(element, selector) {
    return element.closest(selector);
}

/**
 * Get siblings of element
 * @param {Element} element - Target element
 * @returns {Element[]}
 */
export function siblings(element) {
    return Array.from(element.parentElement.children).filter(el => el !== element);
}

/**
 * Get index of element among siblings
 * @param {Element} element - Target element
 * @returns {number}
 */
export function index(element) {
    return Array.from(element.parentElement.children).indexOf(element);
}

/**
 * Check if element is visible
 * @param {Element} element - Target element
 * @returns {boolean}
 */
export function isVisible(element) {
    return !!(element.offsetWidth || element.offsetHeight || element.getClientRects().length);
}

/**
 * Get element position relative to viewport
 * @param {Element} element - Target element
 * @returns {DOMRect}
 */
export function getRect(element) {
    return element.getBoundingClientRect();
}

/**
 * Scroll element into view smoothly
 * @param {Element} element - Target element
 * @param {Object} options - Scroll options
 */
export function scrollIntoView(element, options = { behavior: 'smooth', block: 'nearest' }) {
    element.scrollIntoView(options);
}

/**
 * Wait for element to exist in DOM
 * @param {string} selector - CSS selector
 * @param {Element} context - Context element
 * @param {number} timeout - Timeout in ms
 * @returns {Promise<Element>}
 */
export function waitForElement(selector, context = document, timeout = 5000) {
    return new Promise((resolve, reject) => {
        const element = context.querySelector(selector);
        if (element) {
            resolve(element);
            return;
        }

        const observer = new MutationObserver(() => {
            const element = context.querySelector(selector);
            if (element) {
                observer.disconnect();
                resolve(element);
            }
        });

        observer.observe(context, { childList: true, subtree: true });

        setTimeout(() => {
            observer.disconnect();
            reject(new Error(`Element ${selector} not found within ${timeout}ms`));
        }, timeout);
    });
}

/**
 * Auto-initialize components with data attributes
 * @param {Object} components - Map of component names to init functions
 */
export function autoInit(components) {
    document.addEventListener('DOMContentLoaded', () => {
        Object.entries(components).forEach(([name, initFn]) => {
            const elements = document.querySelectorAll(`[data-${name}]`);
            elements.forEach(el => {
                try {
                    initFn(el);
                } catch (error) {
                    console.error(`Failed to initialize ${name}:`, error);
                }
            });
        });
    });
}

export default {
    $,
    $$,
    createElement,
    on,
    delegate,
    toggleClass,
    addClass,
    removeClass,
    hasClass,
    setAttributes,
    getData,
    setHTML,
    setText,
    append,
    prepend,
    remove,
    empty,
    closest,
    siblings,
    index,
    isVisible,
    getRect,
    scrollIntoView,
    waitForElement,
    autoInit,
};