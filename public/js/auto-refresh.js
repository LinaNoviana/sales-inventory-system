/**
 * Smart Auto-Refresh Script (PJAX Pattern)
 * Fetches the current page in the background every X milliseconds and silently replaces
 * the HTML of specific DOM elements to provide real-time updates without flickering or 
 * losing input focus.
 */

function initAutoRefresh(selectors, interval = 15000) {
    if (!Array.isArray(selectors) || selectors.length === 0) {
        console.error('initAutoRefresh requires an array of CSS selectors.');
        return;
    }

    setInterval(() => {
        // Prevent refresh if a modal is open or if user is typing in generic inputs
        // Note: we let it refresh if they are just typing in a search bar, as long
        // as the search bar itself is NOT inside the replaced target container.
        const activeModal = document.querySelector('.modal.show');
        if (activeModal) {
            return; // Skip this cycle if they are looking at a modal
        }

        // Fetch the current URL including any query parameters
        const url = window.location.href;

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest', // Standard convention
                'X-Auto-Refresh': 'true' // Custom header just in case backend wants to know
            }
        })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.text();
            })
            .then(htmlString => {
                // Parse the returned full HTML page
                const parser = new DOMParser();
                const doc = parser.parseFromString(htmlString, 'text/html');

                // Iterate through requested selectors
                selectors.forEach(selector => {
                    const currentElement = document.querySelector(selector);
                    const newElement = doc.querySelector(selector);

                    // If both current element and incoming element exist, replace innerHTML
                    if (currentElement && newElement) {
                        // Only update if the content actually changed to save CPU/DOM repaints
                        if (currentElement.innerHTML !== newElement.innerHTML) {
                            currentElement.innerHTML = newElement.innerHTML;

                            // Optional: Add a subtle flash off/on effect to indicate an update happened
                            currentElement.style.transition = 'opacity 0.3s ease';
                            currentElement.style.opacity = '0.5';
                            setTimeout(() => {
                                currentElement.style.opacity = '1';
                            }, 300);
                        }
                    }
                });
            })
            .catch(error => {
                // Silently fail on network disconnects so user doesn't get spammed with alerts
                console.warn('Auto-refresh failed this cycle:', error);
            });
    }, interval);
}
