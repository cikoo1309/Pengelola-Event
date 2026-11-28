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
        logoSrc: rootElement.dataset.logoSrc,
        baseColor: '#120508',
        pillColor: '#50121f',
        pillTextColor: '#f4f4f5',
        hoveredPillTextColor: '#ffffff',
    }));
}
