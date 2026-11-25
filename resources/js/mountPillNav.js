import React from 'react';
import { createRoot } from 'react-dom/client';
import { PillNav } from './PillNav.jsx';

export function mountPillNav() {
    const rootElement = document.getElementById('participant-pill-nav');

    if (!rootElement) {
        return;
    }

    const items = JSON.parse(rootElement.dataset.items);

    createRoot(rootElement).render(React.createElement(PillNav, {
        items,
        homeHref: rootElement.dataset.homeHref,
        baseColor: '#50121f',
        pillColor: '#21191e',
        pillTextColor: '#f4f4f5',
        hoveredPillTextColor: '#ffffff',
    }));
}
