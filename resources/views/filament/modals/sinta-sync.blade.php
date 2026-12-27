<div>
    <style>
        .sinta-sync-root {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding-top: 0.25rem;
            font-size: 0.875rem;
            line-height: 1.5;
            color: #0f172a;
        }

        .dark .sinta-sync-root {
            color: #f1f5f9;
        }

        /* Input Field */
        .sinta-sync-field {
            display: flex;
            flex-direction: column;
            gap: 0.375rem;
        }

        .sinta-sync-label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #334155;
        }

        .dark .sinta-sync-label {
            color: #e2e8f0;
        }

        .sinta-sync-input {
            width: 100%;
            box-sizing: border-box;
            padding: 0.625rem 0.875rem;
            border-radius: 0.625rem;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #0f172a;
            font-size: 0.875rem;
            font-weight: 500;
            line-height: 1.4;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .sinta-sync-input::placeholder {
            color: #94a3b8;
        }

        .sinta-sync-input:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
        }

        .sinta-sync-input:disabled {
            background-color: #f1f5f9;
            color: #64748b;
            cursor: not-allowed;
        }

        .dark .sinta-sync-input {
            border-color: #334155;
            background-color: #0f172a;
            color: #f8fafc;
        }

        .dark .sinta-sync-input::placeholder {
            color: #64748b;
        }

        .dark .sinta-sync-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
        }

        .dark .sinta-sync-input:disabled {
            background-color: rgba(15, 23, 42, 0.65);
            border-color: #1e293b;
            color: #94a3b8;
        }

        /* Status Panel */
        .sinta-sync-status {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 1rem;
            border-radius: 0.75rem;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .dark .sinta-sync-status {
            background-color: #1e293b;
            border-color: #334155;
        }

        .sinta-sync-status.is-completed {
            background-color: #ecfdf5;
            border-color: #a7f3d0;
        }

        .dark .sinta-sync-status.is-completed {
            background-color: rgba(16, 185, 129, 0.1);
            border-color: rgba(52, 211, 153, 0.3);
        }

        .sinta-sync-status.has-error {
            border-color: #fda4af;
        }

        .dark .sinta-sync-status.has-error {
            border-color: rgba(251, 113, 133, 0.4);
        }

        .sinta-sync-status-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .sinta-sync-status-title {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #0f172a;
        }

        .dark .sinta-sync-status-title {
            color: #f8fafc;
        }

        .sinta-sync-dot {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 9999px;
            background-color: #94a3b8;
            flex-shrink: 0;
        }

        .sinta-sync-dot.is-running {
            background-color: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65);
            animation: sinta-sync-pulse 1.5s infinite;
        }

        .sinta-sync-dot.is-completed {
            background-color: #10b981;
        }

        .sinta-sync-dot.has-error {
            background-color: #f43f5e;
        }

        @keyframes sinta-sync-pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65);
            }
            70% {
                box-shadow: 0 0 0 7px rgba(16, 185, 129, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .sinta-sync-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.15rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            background-color: #e2e8f0;
            color: #334155;
        }

        .dark .sinta-sync-badge {
            background-color: #334155;
            color: #e2e8f0;
        }

        .sinta-sync-badge.is-running {
            background-color: #d1fae5;
            color: #065f46;
        }

        .dark .sinta-sync-badge.is-running {
            background-color: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
        }

        .sinta-sync-badge.is-completed {
            background-color: #d1fae5;
            color: #065f46;
        }

        .dark .sinta-sync-badge.is-completed {
            background-color: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
        }

        .sinta-sync-badge.has-error {
            background-color: #ffe4e6;
            color: #9f1239;
        }

        .dark .sinta-sync-badge.has-error {
            background-color: rgba(244, 63, 94, 0.2);
            color: #fda4af;
        }

        /* Stats Grid */
        .sinta-sync-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.5rem;
        }

        .sinta-sync-stat {
            padding: 0.55rem 0.7rem;
            border-radius: 0.5rem;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
        }

        .dark .sinta-sync-stat {
            background-color: #0f172a;
            border-color: #334155;
        }

        .sinta-sync-stat-label {
            font-size: 0.6875rem;
            font-weight: 500;
            color: #64748b;
        }

        .dark .sinta-sync-stat-label {
            color: #94a3b8;
        }

        .sinta-sync-stat-value {
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.25;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
        }

        .dark .sinta-sync-stat-value {
            color: #f8fafc;
        }

        .sinta-sync-stat-value.is-success {
            color: #047857;
        }

        .dark .sinta-sync-stat-value.is-success {
            color: #34d399;
        }

        .sinta-sync-stat-value.is-danger {
            color: #be123c;
        }

        .dark .sinta-sync-stat-value.is-danger {
            color: #fb7185;
        }

        /* Progress Bar */
        .sinta-sync-progress-track {
            width: 100%;
            height: 0.45rem;
            border-radius: 9999px;
            background-color: #e2e8f0;
            overflow: hidden;
            position: relative;
        }

        .dark .sinta-sync-progress-track {
            background-color: #334155;
        }

        .sinta-sync-progress-bar {
            height: 100%;
            border-radius: 9999px;
            background: linear-gradient(90deg, #059669 0%, #10b981 100%);
            transition: width 0.35s ease;
        }

        .sinta-sync-progress-bar.is-indeterminate {
            width: 40%;
            position: absolute;
            top: 0;
            left: 0;
            animation: sinta-sync-indeterminate 1.4s ease-in-out infinite;
        }

        @keyframes sinta-sync-indeterminate {
            0% {
                left: -40%;
            }
            100% {
                left: 100%;
            }
        }

        .sinta-sync-message {
            margin: 0;
            font-size: 0.8125rem;
            line-height: 1.5;
            color: #475569;
            word-break: break-word;
        }

        .dark .sinta-sync-message {
            color: #cbd5e1;
        }

        .sinta-sync-error {
            padding: 0.625rem 0.75rem;
            border-radius: 0.5rem;
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
            font-size: 0.78125rem;
            font-weight: 500;
            line-height: 1.45;
        }

        .dark .sinta-sync-error {
            background-color: rgba(244, 63, 94, 0.14);
            border-color: rgba(251, 113, 133, 0.32);
            color: #fecdd3;
        }

        /* Actions Footer */
        .sinta-sync-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            padding-top: 0.25rem;
        }

        .sinta-sync-hint {
            font-size: 0.75rem;
            color: #64748b;
            margin: 0;
        }

        .dark .sinta-sync-hint {
            color: #94a3b8;
        }

        .sinta-sync-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.6rem 1.1rem;
            border-radius: 0.625rem;
            border: none;
            font-size: 0.8125rem;
            font-weight: 600;
            line-height: 1.25;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.12s ease, box-shadow 0.15s ease;
            margin-left: auto;
        }

        .sinta-sync-btn:active {
            transform: translateY(1px);
        }

        .sinta-sync-btn-start {
            background-color: #059669;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.28);
        }

        .sinta-sync-btn-start:hover {
            background-color: #047857;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.35);
        }

        .sinta-sync-btn-stop {
            background-color: #e11d48;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(225, 29, 72, 0.28);
        }

        .sinta-sync-btn-stop:hover {
            background-color: #be123c;
            box-shadow: 0 4px 10px rgba(225, 29, 72, 0.35);
        }

        .sinta-sync-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .sinta-sync-spin {
            animation: sinta-sync-rotate 1s linear infinite;
        }

        @keyframes sinta-sync-rotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    @livewire('admin.sinta-sync-runner')
</div>
