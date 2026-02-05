<style>
    .admin-actions,
    .admin-btn-row {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    .admin-form-field {
        display: grid;
        gap: 6px;
    }
    .admin-form {
        display: grid;
        gap: 12px;
    }
    .admin-form-field > label {
        font-size: 13px;
        font-weight: 700;
        color: var(--ink);
    }
    .admin-form-help {
        font-size: 12px;
        color: var(--muted);
    }
    .admin-actions-tight {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .admin-mt-16 { margin-top: 16px; }
    .admin-mt-6 { margin-top: 6px; }
    .admin-empty {
        padding: 12px;
        color: var(--muted);
    }
    .btn-subtle {
        background: #008d86;
    }
    .btn-mini {
        padding: 6px 10px;
    }
    .admin-mobile-sticky-actions {
        position: sticky;
        bottom: 0;
        z-index: 2;
        background: color-mix(in srgb, var(--surface) 92%, var(--paper) 8%);
        border-top: 1px solid var(--line-soft);
        padding-top: 10px;
    }

    .admin-table-wrap {
        overflow: auto;
        border: 1px solid var(--line-soft);
        border-radius: 10px;
        -webkit-overflow-scrolling: touch;
    }
    .admin-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .admin-table th {
        text-align: left;
        padding: 10px;
        border-bottom: 1px solid var(--line-soft);
        background: color-mix(in srgb, var(--surface) 86%, var(--paper) 14%);
    }
    .admin-table td {
        padding: 10px;
        border-bottom: 1px solid var(--line-soft);
    }

    .admin-filter-grid {
        display: grid;
        gap: 10px;
        grid-template-columns: 2fr repeat(4, minmax(140px, 1fr)) auto;
        align-items: end;
    }
    .admin-trend-grid {
        display: grid;
        gap: 10px;
        grid-template-columns: repeat(2, minmax(160px, 1fr)) auto auto;
        align-items: end;
    }
    .admin-label { margin-bottom: 0; }
    .admin-span-2 { grid-column: span 2; }

    .admin-dashboard-grid {
        display: grid;
        gap: 20px;
        grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
    }
    .admin-header-actions {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }
    .admin-header-copy h2,
    .admin-header-copy h3 {
        margin: 0;
    }
    .admin-header-subtitle {
        margin: 4px 0 0;
        font-size: 12px;
        color: var(--muted);
    }
    .admin-header-right {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }
    .admin-page-grid {
        display: grid;
        gap: 20px;
        grid-template-columns: repeat(var(--admin-grid-cols, 3), minmax(0, 1fr));
    }
    .admin-stat-card { padding: 14px 16px; }
    .admin-stat-label {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .03em;
    }
    .admin-stat-value {
        margin: 6px 0 2px;
        font-size: 30px;
        line-height: 1.05;
    }
    .admin-stat-hint {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
    }
    .admin-chart-wrap {
        position: relative;
        min-height: 170px;
    }
    .admin-chart-wrap canvas {
        width: 100%;
    }
    .admin-chart-skeleton {
        position: absolute;
        inset: 0;
        border-radius: 10px;
        border: 1px solid var(--line-soft);
        background: linear-gradient(
            90deg,
            color-mix(in srgb, var(--surface) 88%, var(--paper) 12%) 25%,
            color-mix(in srgb, var(--surface) 78%, var(--paper) 22%) 50%,
            color-mix(in srgb, var(--surface) 88%, var(--paper) 12%) 75%
        );
        background-size: 220% 100%;
        animation: admin-shimmer 1.2s infinite linear;
        display: none;
    }
    .admin-chart-skeleton.show { display: block; }
    .admin-quick-range {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 10px;
    }
    .admin-quick-range .btn {
        padding: 6px 10px;
        font-size: 12px;
    }
    .admin-trend-status {
        font-size: 12px;
        color: var(--muted);
        min-height: 18px;
        margin-top: 8px;
    }

    .taxonomy-list { display: block; }
    .taxonomy-item { padding: 6px 0; border-bottom: 1px solid var(--line-soft); }
    .topic-list { display: flex; gap: 8px; flex-wrap: wrap; }
    .taxonomy-form { display: grid; gap: 12px; }
    .taxonomy-sticky-actions { margin-top: 2px; }

    .ads-admin-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(280px, .85fr);
        gap: 20px;
    }
    .ads-form-grid { display: grid; gap: 12px; }
    .ads-field input,
    .ads-field textarea {
        width: 100%;
        border: 1px solid var(--input-border);
        background: var(--input-bg);
        color: var(--ink);
        border-radius: 10px;
        padding: 10px 12px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 13px;
        line-height: 1.45;
    }
    .ads-field textarea { resize: vertical; min-height: 96px; }
    .ads-side-list {
        margin: 0;
        padding-left: 18px;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.55;
        display: grid;
        gap: 6px;
    }
    .ads-status { display: grid; gap: 8px; margin-top: 10px; }
    .ads-status-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        border: 1px solid var(--line-soft);
        border-radius: 10px;
        font-size: 13px;
    }
    .ads-status-item strong { font-size: 12px; color: var(--muted); font-weight: 700; }
    .ads-code-preview {
        margin-top: 8px;
        background: color-mix(in srgb, var(--surface) 82%, var(--paper) 18%);
        border: 1px solid var(--line-soft);
        border-radius: 10px;
        padding: 10px;
        max-height: 220px;
        overflow: auto;
    }
    .ads-code-preview pre {
        margin: 0;
        white-space: pre-wrap;
        word-break: break-word;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 12px;
        color: var(--ink);
    }
    .ads-help { margin-top: 8px; font-size: 12px; color: var(--muted); }
    .ads-empty { margin-top: 10px; }
    .ads-sticky-actions { margin-top: 2px; }

    @keyframes admin-shimmer {
        0% { background-position: 100% 0; }
        100% { background-position: -100% 0; }
    }

    :root[data-theme="dark"] .btn-subtle {
        background: color-mix(in srgb, var(--accent) 72%, #000 28%);
    }
    :root[data-theme="dark"] .admin-table th {
        color: #fff;
        border-bottom-color: color-mix(in srgb, var(--line-soft) 75%, #fff 25%);
    }
    :root[data-theme="dark"] .admin-table td {
        border-bottom-color: color-mix(in srgb, var(--line-soft) 85%, #000 15%);
    }
    :root[data-theme="dark"] .admin-table-wrap,
    :root[data-theme="dark"] .admin-chart-skeleton {
        border-color: var(--line-soft);
    }

    @media (max-width: 1180px) {
        .admin-dashboard-grid { grid-template-columns: 1fr; }
        .admin-page-grid { grid-template-columns: repeat(min(2, var(--admin-grid-cols, 3)), minmax(0, 1fr)); }
    }
    @media (max-width: 980px) {
        .admin-filter-grid,
        .admin-trend-grid { grid-template-columns: 1fr; }
        .admin-span-2 { grid-column: auto; }
        .admin-table { font-size: 13px; }
        .admin-table th,
        .admin-table td { padding: 8px; }
        .admin-page-grid { grid-template-columns: 1fr; }
        .admin-header-actions {
            align-items: flex-start;
            flex-direction: column;
        }
        .admin-header-right {
            width: 100%;
            justify-content: flex-start;
        }
        .ads-admin-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 780px) {
        .taxonomy-sticky-actions { margin: 0 -2px; padding: 10px 2px 0; }
    }
    @media (min-width: 981px) {
        .admin-mobile-sticky-actions {
            position: static;
            background: transparent;
            border-top: 0;
            padding-top: 0;
        }
    }
</style>
