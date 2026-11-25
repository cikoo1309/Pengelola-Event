import React from 'react';

/**
 * Reusable LightBeamButton adapted to the Red Noir theme using CSS @property border rotation.
 */
export function LightBeamButton({
    children,
    className = '',
    onClick,
    as: Component = 'button',
    gradientColors = ['#ef233c', '#ff8fa3', '#ef233c'],
    style,
    ...props
}) {
    const gradientString = `conic-gradient(from var(--gradient-angle), transparent 0%, ${gradientColors[0]} 38%, ${gradientColors[1]} 50%, ${gradientColors[2]} 58%, transparent 66%, transparent 100%)`;
    const mergedClassName = `light-beam-btn group relative isolate inline-flex items-center justify-center overflow-hidden rounded-full bg-neutral-950 px-5 py-2 text-xs font-semibold text-white transition-all duration-300 hover:scale-[1.02] hover:bg-neutral-900 active:scale-[0.98] ${className}`.trim();

    return (
        <Component
            onClick={onClick}
            className={mergedClassName}
            style={style}
            {...props}
        >
            <span className="relative z-10 flex items-center gap-2">{children}</span>
            <span
                className="light-beam-ring animate-border-spin"
                style={{ '--gradient-angle': '0deg', background: gradientString }}
                aria-hidden="true"
            />
            <span className="light-beam-surface" aria-hidden="true" />
            <span className="light-beam-shine" aria-hidden="true" />
        </Component>
    );
}

export default LightBeamButton;
