import type { LiveOptions } from '@inertiajs/core';

/**
 * A live props transport that refreshes subscribed props on an interval.
 *
 * Live props normally listen for a broadcast event. This application does not
 * run a websocket broadcaster, so instead of waiting for a pushed event we ask
 * Inertia to refresh the subscribed props on a short interval. Inertia still
 * performs a partial reload of only the live props, so the cost stays low.
 */
export function livePolling(interval = 4000): LiveOptions {
    return {
        transport: {
            subscribe(_channel, _event, handler) {
                if (typeof window === 'undefined') {
                    return () => {};
                }

                const timer = window.setInterval(() => handler(null), interval);

                return () => window.clearInterval(timer);
            },
        },
    };
}
