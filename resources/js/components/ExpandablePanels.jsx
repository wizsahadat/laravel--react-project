import { useState } from 'react';

/**
 * Side-by-side vertical panels where clicking a panel's toggle expands it
 * (flex-grow increases) and collapses the others — CSS handles the
 * flex/opacity/max-height transitions (see .panel* rules in index.css).
 *
 * panels: [{ id, title, icon, count, items: [{label, sub?}] }]
 */
export default function ExpandablePanels({ panels, defaultOpen = null }) {
  const [openId, setOpenId] = useState(defaultOpen ?? panels[0]?.id ?? null);

  return (
    <div className="panel-row">
      {panels.map((panel) => {
        const expanded = openId === panel.id;
        return (
          <div
            key={panel.id}
            className={`panel ${expanded ? 'expanded' : ''}`}
            onClick={() => !expanded && setOpenId(panel.id)}
          >
            <div className="panel-header">
              <div className="flex items-center gap-3">
                <span className="text-2xl">{panel.icon}</span>
                <div>
                  <div className="font-syne font-bold text-sm">{panel.title}</div>
                  <div className="text-xs text-gray-400">{panel.count} item{panel.count !== 1 ? 's' : ''}</div>
                </div>
              </div>
              <button
                aria-label={expanded ? 'Collapse' : 'Expand'}
                onClick={(e) => { e.stopPropagation(); setOpenId(expanded ? null : panel.id); }}
                className="panel-toggle-icon w-8 h-8 rounded-lg bg-emerald/10 text-emerald flex items-center justify-center text-lg shrink-0"
              >
                +
              </button>
            </div>
            <div className="panel-body">
              {panel.items.length === 0 ? (
                <p className="text-sm text-gray-400 py-4">এখানে কিছু নেই।</p>
              ) : (
                <ul className="flex flex-col gap-2 pb-2">
                  {panel.items.map((item, i) => (
                    <li key={i} className="bg-mist rounded-xl px-3.5 py-2.5">
                      <div className="text-sm font-semibold">{item.label}</div>
                      {item.sub && <div className="text-xs text-gray-400 mt-0.5">{item.sub}</div>}
                    </li>
                  ))}
                </ul>
              )}
            </div>
          </div>
        );
      })}
    </div>
  );
}
