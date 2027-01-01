<style>
    /* =========================================
       1. MÀU SẮC VÀ CẤU HÌNH CHUNG
    ========================================= */

    :root {
        --prj-primary: #4f46e5;
        --prj-primary-dark: #4338ca;
        --prj-primary-light: #eef2ff;

        --prj-background: #f8fafc;
        --prj-surface: #ffffff;

        --prj-text: #0f172a;
        --prj-secondary: #475569;
        --prj-muted: #64748b;

        --prj-border: #e2e8f0;

        --prj-success: #15803d;
        --prj-danger: #b91c1c;
        --prj-warning: #92400e;

        --prj-radius: 16px;

        --prj-shadow:
            0 1px 3px rgba(15, 23, 42, 0.05),
            0 1px 2px rgba(15, 23, 42, 0.03);

        --prj-transition: 0.2s ease;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        min-height: 100vh;

        font-family:
            ui-sans-serif,
            system-ui,
            -apple-system,
            "Segoe UI",
            sans-serif;

        font-size: 14px;
        line-height: 1.5;

        color: var(--prj-text);
        background: var(--prj-background);
    }

    a {
        text-decoration: none;
        color: var(--prj-primary);
    }

    button,
    input,
    select,
    textarea {
        font: inherit;
    }

    button {
        cursor: pointer;
    }

    button:disabled {
        cursor: not-allowed;
        opacity: 0.6;
    }

    a:focus-visible,
    button:focus-visible {
        outline: 3px solid #a5b4fc;
        outline-offset: 3px;
    }

    .prj-container {
        width: 100%;
        max-width: 1152px;

        margin: 0 auto;
        padding: 0 24px;
    }

    .prj-icon {
        width: 18px;
        height: 18px;
        flex-shrink: 0;

        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* =========================================
       2. HEADER
    ========================================= */

    .prj-header {
        background: var(--prj-surface);
        border-bottom: 1px solid var(--prj-border);
    }

    .prj-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;

        gap: 16px;
        min-height: 64px;
        padding: 16px 0;
    }

    .prj-brand {
        display: inline-flex;
        align-items: center;

        font-size: 16px;
        font-weight: 700;
        color: var(--prj-text);
    }

    .prj-brand span {
        color: var(--prj-primary);
    }

    .prj-user {
        display: flex;
        align-items: center;
        flex-wrap: wrap;

        gap: 20px;
        font-size: 14px;
    }

    .prj-user a,
    .prj-logout {
        color: var(--prj-secondary);
        transition: color var(--prj-transition);
    }

    .prj-user a:hover,
    .prj-logout:hover {
        color: var(--prj-primary);
    }

    .prj-logout {
        padding: 0;
        background: transparent;
        border: none;
    }

    .prj-profile {
        display: flex;
        align-items: center;
        gap: 9px;
        font-weight: 500;
    }

    .prj-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        width: 34px;
        height: 34px;
        flex-shrink: 0;

        border-radius: 50%;

        background: var(--prj-primary-light);
        color: var(--prj-primary-dark);

        font-size: 12px;
        font-weight: 700;
    }

    /* =========================================
       3. THANH ĐIỀU HƯỚNG
    ========================================= */

    .prj-nav {
        display: flex;
        align-items: center;
        gap: 24px;

        border-top: 1px solid var(--prj-border);

        overflow-x: auto;
        scrollbar-width: thin;
    }

    .prj-nav a {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 14px 4px;

        color: var(--prj-secondary);

        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;

        border-bottom: 2px solid transparent;

        transition:
            color var(--prj-transition),
            border-color var(--prj-transition);
    }

    .prj-nav a:hover,
    .prj-nav a.active {
        color: var(--prj-primary);
        border-bottom-color: var(--prj-primary);
    }

    /* =========================================
       4. TIÊU ĐỀ VÀ BREADCRUMBS
    ========================================= */

    .prj-main {
        padding-top: 32px;
        padding-bottom: 56px;
    }

    .prj-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;

        margin-bottom: 22px;

        font-size: 13px;
        color: var(--prj-muted);
    }

    .prj-breadcrumb a {
        color: var(--prj-muted);
    }

    .prj-breadcrumb a:hover {
        color: var(--prj-primary);
    }

    .prj-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;

        gap: 16px;
        margin-bottom: 28px;
    }

    .prj-heading h1 {
        margin: 0;

        font-size: 30px;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.6px;
    }

    .prj-description {
        margin: 7px 0 0;

        color: var(--prj-muted);
        font-size: 15px;
    }

    .prj-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* =========================================
       5. BUTTON
    ========================================= */

    .prj-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        min-height: 42px;
        padding: 10px 18px;

        border: 1px solid transparent;
        border-radius: 10px;

        background: var(--prj-primary);
        color: #ffffff;

        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;

        box-shadow: var(--prj-shadow);

        transition:
            background var(--prj-transition),
            box-shadow var(--prj-transition),
            transform var(--prj-transition);
    }

    .prj-btn:hover:not(:disabled) {
        background: var(--prj-primary-dark);
        transform: translateY(-1px);

        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.18);
    }

    .prj-btn-secondary {
        background: #ffffff;
        color: var(--prj-secondary);
        border-color: var(--prj-border);
    }

    .prj-btn-secondary:hover:not(:disabled) {
        background: #f1f5f9;
        box-shadow: var(--prj-shadow);
    }

    .prj-btn-danger {
        background: #dc2626;
        color: #ffffff;
    }

    .prj-btn-danger:hover:not(:disabled) {
        background: #b91c1c;
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.15);
    }

    .prj-btn-success {
        background: #15803d;
        color: #ffffff;
    }

    .prj-btn-success:hover:not(:disabled) {
        background: #166534;
        box-shadow: 0 4px 10px rgba(21, 128, 61, 0.15);
    }

    .prj-btn-sm {
        min-height: 34px;
        padding: 6px 12px;
        font-size: 13px;
    }

    /* =========================================
       6. CARD
    ========================================= */

    .prj-card {
        min-width: 0;
        padding: 24px;

        background: var(--prj-surface);

        border: 1px solid var(--prj-border);
        border-radius: var(--prj-radius);

        box-shadow: var(--prj-shadow);
    }

    .prj-card + .prj-card {
        margin-top: 20px;
    }

    .prj-card-title {
        margin: 0;

        font-size: 17px;
        font-weight: 650;
        color: var(--prj-text);
    }

    .prj-card-description {
        margin: 5px 0 0;

        font-size: 14px;
        color: var(--prj-muted);
    }

    .prj-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;

        gap: 14px;
        margin-bottom: 20px;
    }

    /* =========================================
       7. THẺ THỐNG KÊ
    ========================================= */

    .prj-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;

        margin-bottom: 24px;
    }

    .prj-stat {
        display: flex;
        align-items: center;
        gap: 16px;

        min-width: 0;
        padding: 20px;

        background: var(--prj-surface);

        border: 1px solid var(--prj-border);
        border-radius: var(--prj-radius);

        box-shadow: var(--prj-shadow);

        transition:
            transform var(--prj-transition),
            box-shadow var(--prj-transition);
    }

    .prj-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(15, 23, 42, 0.07);
    }

    .prj-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 48px;
        height: 48px;
        flex-shrink: 0;

        border-radius: 14px;
    }

    .prj-stat-icon .prj-icon {
        width: 24px;
        height: 24px;
    }

    .prj-stat-label {
        margin: 0;

        font-size: 13px;
        font-weight: 500;
        color: var(--prj-muted);
    }

    .prj-stat-value {
        margin: 3px 0 0;

        font-size: 26px;
        font-weight: 700;
        line-height: 1.2;
    }

    .prj-indigo {
        background: #eef2ff;
        color: #4f46e5;
    }

    .prj-blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .prj-green {
        background: #ecfdf5;
        color: #047857;
    }

    .prj-amber {
        background: #fffbeb;
        color: #b45309;
    }

    /* =========================================
       8. FORM NHẬP LIỆU
    ========================================= */

    .prj-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .prj-form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .prj-form-full {
        grid-column: 1 / -1;
    }

    .prj-label {
        font-weight: 600;
        color: var(--prj-secondary);
    }

    .prj-required {
        color: var(--prj-danger);
    }

    .prj-input {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 42px;

        padding: 10px 14px;

        color: var(--prj-text);
        background: #ffffff;

        border: 1px solid #cbd5e1;
        border-radius: 10px;

        outline: none;

        transition:
            border-color var(--prj-transition),
            box-shadow var(--prj-transition);
    }

    .prj-input::placeholder {
        color: #64748b;
    }

    .prj-input:focus {
        border-color: var(--prj-primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
    }

    .prj-input:disabled {
        background: #f1f5f9;
        cursor: not-allowed;
    }

    textarea.prj-input {
        resize: vertical;
        min-height: 110px;
    }

    .prj-field-error {
        color: var(--prj-danger);
        font-size: 13px;
    }

    .prj-search {
        position: relative;
        width: 100%;
        max-width: 360px;
    }

    .prj-search .prj-icon {
        position: absolute;
        left: 14px;
        top: 50%;

        transform: translateY(-50%);

        color: var(--prj-muted);
        pointer-events: none;
    }

    .prj-search .prj-input {
        padding-left: 42px;
    }

    .prj-filter {
        width: auto;
        min-width: 170px;
    }

    /* =========================================
       9. BẢNG DỮ LIỆU
    ========================================= */

    .prj-table-wrap {
        overflow-x: auto;

        border: 1px solid var(--prj-border);
        border-radius: 12px;
    }

    .prj-table {
        width: 100%;

        border-collapse: collapse;
        text-align: left;
    }

    .prj-table th {
        padding: 13px 16px;

        background: #f8fafc;
        color: var(--prj-secondary);

        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .prj-table td {
        padding: 16px;

        color: var(--prj-secondary);

        border-top: 1px solid var(--prj-border);
        vertical-align: middle;
    }

    .prj-table tbody tr {
        transition: background var(--prj-transition);
    }

    .prj-table tbody tr:hover {
        background: #f8faff;
    }

    .prj-table strong {
        color: var(--prj-text);
        font-weight: 600;
    }

    .prj-code {
        font-size: 13px;
        font-weight: 600;
        color: var(--prj-primary);
        white-space: nowrap;
    }

    .prj-person {
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
    }

    .prj-empty {
        padding: 36px 16px;
        text-align: center;
        color: var(--prj-muted);
    }

    .prj-table-footer {
        margin-top: 18px;
        font-size: 13px;
        color: var(--prj-muted);
    }

    /* =========================================
       10. NHÃN TRẠNG THÁI
    ========================================= */

    .prj-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 5px 11px;
        border-radius: 999px;

        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .prj-badge::before {
        content: "";

        width: 6px;
        height: 6px;

        background: currentColor;
        border-radius: 50%;
    }

    .prj-draft {
        background: #f1f5f9;
        color: #475569;
    }

    .prj-active {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .prj-paused {
        background: #fef3c7;
        color: #92400e;
    }

    .prj-completed {
        background: #dcfce7;
        color: #166534;
    }

    .prj-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    /* =========================================
       11. THÔNG BÁO
    ========================================= */

    .prj-alert {
        padding: 13px 16px;
        margin-bottom: 20px;

        border: 1px solid transparent;
        border-radius: 12px;

        font-size: 14px;
    }

    .prj-alert ul {
        margin: 0;
        padding-left: 18px;
    }

    .prj-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .prj-error {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .prj-warning {
        color: #92400e;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .prj-info {
        color: #3730a3;
        background: #eef2ff;
        border-color: #c7d2fe;
    }

    /* =========================================
       12. RESPONSIVE
    ========================================= */

    @media (max-width: 960px) {
        .prj-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .prj-container {
            padding-left: 16px;
            padding-right: 16px;
        }

        .prj-topbar {
            gap: 12px;
        }

        .prj-user {
            gap: 14px;
            font-size: 13px;
        }

        .prj-profile {
            display: none;
        }

        .prj-nav {
            gap: 18px;
        }

        .prj-main {
            padding-top: 24px;
        }

        .prj-heading h1 {
            font-size: 24px;
        }

        .prj-description {
            font-size: 14px;
        }

        .prj-card {
            padding: 16px;
        }

        .prj-stats {
            gap: 12px;
        }

        .prj-stat {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            padding: 16px;
        }

        .prj-stat-icon {
            width: 40px;
            height: 40px;
        }

        .prj-stat-value {
            font-size: 23px;
        }

        .prj-form-grid {
            grid-template-columns: 1fr;
        }

        .prj-search,
        .prj-filter {
            width: 100%;
            max-width: none;
        }

        .prj-table th,
        .prj-table td {
            padding: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            transition: none !important;
        }
    }

    /* =========================================
   13. THÔNG TIN DỰ ÁN
========================================= */

.prj-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));

    gap: 24px;

    padding: 24px;
    margin-bottom: 22px;

    background: var(--prj-surface);

    border: 1px solid var(--prj-border);
    border-radius: var(--prj-radius);

    box-shadow: var(--prj-shadow);
}

.prj-summary-item {
    display: flex;
    align-items: center;
    gap: 14px;

    min-width: 0;
}

.prj-summary-item + .prj-summary-item {
    padding-left: 24px;
    border-left: 1px solid var(--prj-border);
}

.prj-summary-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 44px;
    height: 44px;
    flex-shrink: 0;

    border-radius: 12px;
}

.prj-summary-icon .prj-icon {
    width: 21px;
    height: 21px;
}

.prj-summary-label {
    margin: 0 0 5px;

    font-size: 13px;
    color: var(--prj-muted);
}

.prj-summary-value {
    margin: 0;

    font-size: 15px;
    font-weight: 600;
    color: var(--prj-text);

    overflow-wrap: anywhere;
}

/* =========================================
   14. MENU CHI TIẾT DỰ ÁN
========================================= */

.prj-project-nav {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;

    padding: 8px;
    margin-bottom: 24px;

    background: var(--prj-surface);

    border: 1px solid var(--prj-border);
    border-radius: 14px;

    box-shadow: var(--prj-shadow);
}

.prj-project-tab {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    min-height: 40px;
    padding: 10px 13px;

    border-radius: 9px;

    color: var(--prj-secondary);

    font-size: 13px;
    font-weight: 500;
    white-space: nowrap;

    transition:
        color var(--prj-transition),
        background var(--prj-transition);
}

.prj-project-tab:hover {
    color: var(--prj-primary);
    background: #f8fafc;
}

.prj-project-tab.active {
    color: var(--prj-primary-dark);
    background: var(--prj-primary-light);
    font-weight: 600;
}

.prj-project-tab .prj-icon {
    width: 17px;
    height: 17px;
}

/* =========================================
   15. NỘI DUNG CHỨC NĂNG
========================================= */

.prj-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;

    gap: 14px;
    margin-bottom: 20px;
}

.prj-section-heading h2 {
    margin: 0;

    font-size: 20px;
    font-weight: 650;
    color: var(--prj-text);
}

.prj-detail-grid {
    display: grid;
    grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
    align-items: start;
    gap: 20px;
}

.prj-detail-grid > .prj-card {
    margin-top: 0;
}

.prj-detail-row {
    display: grid;
    grid-template-columns: 145px minmax(0, 1fr);
    gap: 20px;

    padding: 15px 0;

    border-bottom: 1px solid var(--prj-border);
}

.prj-detail-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.prj-detail-label {
    color: var(--prj-muted);
    font-size: 14px;
}

.prj-detail-value {
    color: var(--prj-text);
    font-weight: 500;
    overflow-wrap: anywhere;
}

.prj-divider {
    height: 1px;
    margin: 20px 0;
    border: none;
    background: var(--prj-border);
}

/* =========================================
   16. DANH SÁCH THÀNH VIÊN
========================================= */

.prj-member {
    display: flex;
    align-items: center;
    gap: 12px;

    padding: 14px 0;

    border-bottom: 1px solid var(--prj-border);
}

.prj-member:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.prj-member-name {
    margin: 0;

    font-size: 14px;
    font-weight: 600;
    color: var(--prj-text);
}

.prj-member-role {
    margin: 3px 0 0;

    font-size: 13px;
    color: var(--prj-muted);
}

/* =========================================
   17. TRẠNG THÁI CHƯA CÓ DỮ LIỆU
========================================= */

.prj-empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    min-height: 240px;
    padding: 36px 20px;

    text-align: center;
}

.prj-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 64px;
    height: 64px;

    margin-bottom: 18px;

    border-radius: 18px;

    background: var(--prj-primary-light);
    color: var(--prj-primary);
}

.prj-empty-icon .prj-icon {
    width: 30px;
    height: 30px;
}

.prj-empty-state h3 {
    margin: 0 0 8px;

    color: var(--prj-text);
    font-size: 17px;
    font-weight: 600;
}

.prj-empty-state p {
    max-width: 420px;
    margin: 0;

    color: var(--prj-muted);
    line-height: 1.7;
}

/* =========================================
   18. RESPONSIVE CHI TIẾT DỰ ÁN
========================================= */

@media (max-width: 900px) {
    .prj-detail-grid {
        grid-template-columns: 1fr;
    }

    .prj-summary {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .prj-summary-item + .prj-summary-item {
        padding-left: 0;
        padding-top: 16px;

        border-left: none;
        border-top: 1px solid var(--prj-border);
    }
}

@media (max-width: 640px) {
    .prj-summary {
        padding: 16px;
    }

    .prj-project-nav {
        flex-wrap: nowrap;
        overflow-x: auto;
        scrollbar-width: thin;
    }

    .prj-project-tab {
        flex-shrink: 0;
    }

    .prj-detail-row {
        grid-template-columns: 1fr;
        gap: 5px;
    }

    .prj-section-heading h2 {
        font-size: 18px;
    }
}
/* =========================================
   19. THANH ĐIỀU HƯỚNG NGHIỆP VỤ VÀ AI
========================================= */

.prj-navigation-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 12px;

    padding: 8px;
    margin-bottom: 24px;

    background: var(--prj-surface);

    border: 1px solid var(--prj-border);
    border-radius: 16px;

    box-shadow: var(--prj-shadow);
}

.prj-navigation-bar .prj-project-nav {
    display: flex;
    align-items: center;
    flex: 1;
    flex-wrap: wrap;

    min-width: 0;

    gap: 4px;

    padding: 0;
    margin: 0;

    border: none;
    border-radius: 0;

    background: transparent;
    box-shadow: none;
}

.prj-navigation-bar .prj-project-tab {
    padding: 10px 13px;
}

/* =========================================
   20. NÚT TRỢ LÝ AI
========================================= */

.prj-ai-container {
    position: relative;

    flex-shrink: 0;

    padding-left: 14px;

    border-left: 1px solid var(--prj-border);
}

.prj-ai-menu {
    position: relative;
}

.prj-ai-trigger {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 9px;

    min-height: 42px;
    padding: 10px 16px;

    color: #ffffff;

    background: linear-gradient(
        120deg,
        #4f46e5,
        #7c3aed
    );

    border: none;
    border-radius: 11px;

    font-size: 14px;
    font-weight: 600;

    cursor: pointer;
    user-select: none;

    white-space: nowrap;
    list-style: none;

    box-shadow: 0 3px 9px rgba(99, 102, 241, 0.18);

    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
}

.prj-ai-trigger::-webkit-details-marker {
    display: none;
}

.prj-ai-trigger::marker {
    content: "";
}

.prj-ai-trigger:hover {
    transform: translateY(-1px);

    box-shadow: 0 6px 16px rgba(99, 102, 241, 0.28);
}

.prj-ai-trigger:focus-visible {
    outline: 3px solid #a5b4fc;
    outline-offset: 3px;
}

.prj-ai-trigger.is-active {
    box-shadow:
        0 0 0 3px #ddd6fe,
        0 4px 12px rgba(99, 102, 241, 0.2);
}

.prj-ai-sparkle {
    width: 20px;
    height: 20px;

    transition: transform 0.3s ease;
}

.prj-ai-trigger:hover .prj-ai-sparkle {
    transform: rotate(15deg) scale(1.1);
}

.prj-ai-chevron {
    width: 15px;
    height: 15px;

    transition: transform 0.2s ease;
}

.prj-ai-menu[open] .prj-ai-chevron {
    transform: rotate(180deg);
}

/* =========================================
   21. MENU MỞ RỘNG AI
========================================= */

.prj-ai-dropdown {
    position: absolute;
    top: calc(100% + 14px);
    right: 0;

    z-index: 100;

    width: 340px;
    max-width: calc(100vw - 48px);

    overflow: hidden;

    background: #ffffff;

    border: 1px solid #e2e8f0;
    border-radius: 18px;

    box-shadow:
        0 18px 45px rgba(15, 23, 42, 0.12),
        0 4px 12px rgba(15, 23, 42, 0.04);

    transform-origin: top right;
}

.prj-ai-menu[open] .prj-ai-dropdown {
    animation: prj-ai-open 0.2s ease-out;
}

@keyframes prj-ai-open {
    from {
        opacity: 0;
        transform: translateY(-8px) scale(0.98);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* =========================================
   22. HEADER CỦA TRỢ LÝ AI
========================================= */

.prj-ai-header {
    display: flex;
    align-items: center;
    gap: 13px;

    padding: 20px;

    background:
        radial-gradient(
            circle at 100% 0%,
            #e9d5ff 0%,
            transparent 50%
        ),
        linear-gradient(
            135deg,
            #eef2ff,
            #faf5ff
        );

    border-bottom: 1px solid #ede9fe;
}

.prj-ai-logo {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 44px;
    height: 44px;
    flex-shrink: 0;

    border-radius: 13px;

    color: #ffffff;

    background: linear-gradient(
        135deg,
        #6366f1,
        #9333ea
    );

    box-shadow: 0 4px 10px rgba(124, 58, 237, 0.18);
}

.prj-ai-logo .prj-icon {
    width: 24px;
    height: 24px;
}

.prj-ai-title {
    margin: 0;

    font-size: 16px;
    font-weight: 700;

    color: #312e81;
}

.prj-ai-subtitle {
    margin: 3px 0 0;

    font-size: 13px;
    color: #64748b;
}

/* =========================================
   23. DANH SÁCH CÔNG CỤ AI
========================================= */

.prj-ai-options {
    display: flex;
    flex-direction: column;
    gap: 5px;

    padding: 10px;
}

.prj-ai-option {
    display: flex;
    align-items: center;
    gap: 13px;

    padding: 14px;

    border: 1px solid transparent;
    border-radius: 13px;

    color: var(--prj-text);

    transition:
        background 0.2s ease,
        border-color 0.2s ease;
}

.prj-ai-option:hover {
    background: #f8faff;
    border-color: #e0e7ff;
}

.prj-ai-option.is-active {
    background: #eef2ff;
    border-color: #c7d2fe;
}

.prj-ai-option-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 42px;
    height: 42px;
    flex-shrink: 0;

    border-radius: 12px;
}

.prj-ai-option-icon .prj-icon {
    width: 22px;
    height: 22px;
}

.prj-ai-wbs {
    color: #7c3aed;
    background: #f3e8ff;
}

.prj-ai-risks {
    color: #2563eb;
    background: #dbeafe;
}

.prj-ai-option-content {
    display: flex;
    flex-direction: column;
    flex: 1;
    gap: 4px;

    min-width: 0;
}

.prj-ai-option-title {
    font-size: 14px;
    font-weight: 650;
    color: var(--prj-text);
}

.prj-ai-option-description {
    font-size: 12px;
    line-height: 1.6;
    color: var(--prj-muted);
}

.prj-ai-arrow {
    width: 16px;
    height: 16px;

    color: #94a3b8;

    transition:
        transform 0.2s ease,
        color 0.2s ease;
}

.prj-ai-option:hover .prj-ai-arrow {
    color: var(--prj-primary);
    transform: translateX(3px);
}

/* =========================================
   24. FOOTER CỦA TRỢ LÝ AI
========================================= */

.prj-ai-footer {
    padding: 13px 18px;

    text-align: center;

    font-size: 12px;
    color: var(--prj-muted);

    background: #f8fafc;
    border-top: 1px solid var(--prj-border);
}

/* =========================================
   25. RESPONSIVE MENU AI
========================================= */

@media (max-width: 900px) {
    .prj-navigation-bar {
        align-items: flex-start;
    }

    .prj-navigation-bar .prj-project-tab {
        padding: 9px 11px;
    }

    .prj-ai-trigger {
        padding: 10px 13px;
    }
}

@media (max-width: 640px) {
    .prj-navigation-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
    }

    .prj-navigation-bar .prj-project-nav {
        flex-wrap: nowrap;
        overflow-x: auto;

        width: 100%;

        scrollbar-width: thin;
    }

    .prj-ai-container {
        display: flex;
        justify-content: flex-end;

        padding: 8px 0 0;

        border-left: none;
        border-top: 1px solid var(--prj-border);
    }

    .prj-ai-trigger {
        min-height: 40px;
        font-size: 13px;
    }

    .prj-ai-dropdown {
        width: min(340px, calc(100vw - 56px));
    }

    .prj-ai-option {
        padding: 12px;
        gap: 10px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .prj-ai-menu[open] .prj-ai-dropdown {
        animation: none;
    }

    .prj-ai-trigger,
    .prj-ai-sparkle,
    .prj-ai-chevron,
    .prj-ai-arrow {
        transition: none;
    }
}
</style>