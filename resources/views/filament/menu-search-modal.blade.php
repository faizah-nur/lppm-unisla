@if (filament()->auth()->check())
    @php
        $menuItems = [];

        foreach (filament()->getNavigation() as $group) {
            $groupLabel = $group->getLabel() ?: 'Menu Utama';

            foreach ($group->getItems() as $item) {
                $url = $item->getUrl();
                if ($url) {
                    $menuItems[] = [
                        'label' => $item->getLabel(),
                        'group' => $groupLabel,
                        'url' => $url,
                        'type' => 'menu',
                        'keywords' => strtolower($groupLabel . ' ' . $item->getLabel()),
                    ];
                }

                foreach ($item->getChildItems() as $child) {
                    $childUrl = $child->getUrl();
                    if ($childUrl) {
                        $menuItems[] = [
                            'label' => $child->getLabel(),
                            'group' => $groupLabel . ' / ' . $item->getLabel(),
                            'url' => $childUrl,
                            'type' => 'menu',
                            'keywords' => strtolower($groupLabel . ' ' . $item->getLabel() . ' ' . $child->getLabel()),
                        ];
                    }
                }
            }
        }

        foreach (filament()->getResources() as $resource) {
            if (! $resource::shouldRegisterNavigation() || ! $resource::canAccess()) {
                continue;
            }

            if ($resource::hasPage('create') && $resource::canCreate()) {
                $modelLabel = $resource::getModelLabel();
                $navGroup = $resource::getNavigationGroup() ?: 'Menu Utama';
                $menuItems[] = [
                    'label' => 'Tambah ' . $modelLabel,
                    'group' => 'Buat Baru · ' . $navGroup,
                    'url' => $resource::getUrl('create'),
                    'type' => 'create',
                    'keywords' => strtolower('tambah buat baru create ' . $navGroup . ' ' . $modelLabel . ' ' . $resource::getNavigationLabel()),
                ];
            }
        }
    @endphp

    <style>
        .unisla-cmd-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9998;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 10vh 1rem 1rem;
        }

        .unisla-cmd-panel {
            width: 100%;
            max-width: 36rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 25px 50px -12px rgba(2, 44, 34, 0.28);
            overflow: hidden;
        }

        .dark .unisla-cmd-panel {
            background: #0f172a;
            border-color: #1e293b;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
        }

        .unisla-cmd-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.125rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .dark .unisla-cmd-header {
            border-bottom-color: #1e293b;
        }

        .unisla-cmd-input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            font-size: 0.9375rem;
            color: #0f172a;
            box-shadow: none !important;
        }

        .unisla-cmd-input::placeholder {
            color: #94a3b8;
        }

        .dark .unisla-cmd-input {
            color: #f8fafc;
        }

        .unisla-cmd-list {
            max-height: 22rem;
            overflow-y: auto;
            padding: 0.5rem;
        }

        .unisla-cmd-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            width: 100%;
            padding: 0.65rem 0.85rem;
            border-radius: 0.75rem;
            text-decoration: none;
            text-align: left;
            transition: background-color 0.12s ease, color 0.12s ease;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .unisla-cmd-item-active {
            background: #ecfdf5;
            border-color: #a7f3d0;
        }

        .dark .unisla-cmd-item-active {
            background: rgba(16, 185, 129, 0.16);
            border-color: rgba(16, 185, 129, 0.35);
        }

        .unisla-cmd-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #0f172a;
        }

        .dark .unisla-cmd-title {
            color: #f1f5f9;
        }

        .unisla-cmd-item-active .unisla-cmd-title {
            color: #065f46;
        }

        .dark .unisla-cmd-item-active .unisla-cmd-title {
            color: #6ee7b7;
        }

        .unisla-cmd-group {
            font-size: 0.72rem;
            color: #64748b;
        }

        .dark .unisla-cmd-group {
            color: #94a3b8;
        }

        .unisla-cmd-badge {
            font-size: 0.68rem;
            font-weight: 600;
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
            background: #f1f5f9;
            color: #475569;
            flex-shrink: 0;
        }

        .dark .unisla-cmd-badge {
            background: #1e293b;
            color: #cbd5e1;
        }

        .unisla-cmd-badge-create {
            background: #ecfdf5;
            color: #047857;
        }

        .dark .unisla-cmd-badge-create {
            background: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
        }

        .unisla-cmd-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.625rem 1.125rem;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            font-size: 0.72rem;
            color: #64748b;
        }

        .dark .unisla-cmd-footer {
            background: #0b1120;
            border-top-color: #1e293b;
            color: #94a3b8;
        }

        .unisla-cmd-kbd {
            display: inline-flex;
            align-items: center;
            padding: 0.1rem 0.4rem;
            border-radius: 0.375rem;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.68rem;
            font-weight: 600;
        }

        .dark .unisla-cmd-kbd {
            border-color: #334155;
            background: #1e293b;
            color: #cbd5e1;
        }

        .unisla-cmd-trigger {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.375rem 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1;
            background: rgba(248, 250, 252, 0.9);
            color: #475569;
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .unisla-cmd-trigger:hover {
            border-color: #10b981;
            color: #065f46;
            background: #ecfdf5;
        }

        .dark .unisla-cmd-trigger {
            border-color: #334155;
            background: rgba(30, 41, 59, 0.85);
            color: #cbd5e1;
        }

        .dark .unisla-cmd-trigger:hover {
            border-color: #10b981;
            color: #6ee7b7;
            background: rgba(16, 185, 129, 0.14);
        }

        .unisla-cmd-loader-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes unislaCmdSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .unisla-cmd-spinner {
            width: 3rem;
            height: 3rem;
            border-radius: 9999px;
            border: 4px solid rgba(255, 255, 255, 0.25);
            border-top-color: #10b981;
            animation: unislaCmdSpin 0.75s linear infinite;
        }
    </style>

    <div
        x-data="{
            isOpen: false,
            isNavigating: false,
            query: '',
            selectedIndex: 0,
            items: {{ \Illuminate\Support\Js::from($menuItems) }},
            get filtered() {
                const q = this.query.trim().toLowerCase();
                if (!q) return this.items;
                const terms = q.split(/\s+/);
                return this.items.filter(item => terms.every(term => item.keywords.includes(term)));
            },
            open() {
                if (this.isNavigating) return;
                this.isOpen = true;
                this.query = '';
                this.selectedIndex = 0;
                this.$nextTick(() => this.$refs.menuSearchInput?.focus());
            },
            close() {
                this.isOpen = false;
            },
            navigate(url) {
                if (!url) return;
                this.isOpen = false;
                this.isNavigating = true;
                requestAnimationFrame(() => {
                    window.location.href = url;
                });
            },
            move(delta) {
                const len = this.filtered.length;
                if (len === 0) return;
                this.selectedIndex = (this.selectedIndex + delta + len) % len;
                this.$nextTick(() => {
                    const el = this.$refs.menuList?.querySelectorAll('.unisla-cmd-item')[this.selectedIndex];
                    el?.scrollIntoView({ block: 'nearest' });
                });
            },
            go() {
                const target = this.filtered[this.selectedIndex];
                if (target?.url) {
                    this.navigate(target.url);
                }
            }
        }"
        @keydown.window="
            if (($event.ctrlKey || $event.metaKey) && $event.key.toLowerCase() === 'k') {
                $event.preventDefault();
                isOpen ? close() : open();
            } else if (isOpen && $event.key === 'Escape') {
                $event.preventDefault();
                close();
            }
        "
        @open-admin-menu-search.window="open()"
        @pageshow.window="isNavigating = false"
    >
        <!-- Modal Pencarian Menu -->
        <div
            x-show="isOpen"
            style="display: none;"
            class="unisla-cmd-backdrop"
            @click="close()"
            role="dialog"
            aria-modal="true"
            aria-label="Cari Menu Navigasi"
        >
        <div class="unisla-cmd-panel" @click.stop>
            <!-- Search Input -->
            <div class="unisla-cmd-header">
                <svg style="width: 1.15rem; height: 1.15rem; color: #059669; flex-shrink: 0;" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input
                    x-ref="menuSearchInput"
                    x-model="query"
                    @input="selectedIndex = 0"
                    @keydown.down.prevent="move(1)"
                    @keydown.up.prevent="move(-1)"
                    @keydown.enter.prevent="go()"
                    type="text"
                    class="unisla-cmd-input"
                    placeholder="Ketik nama menu atau grup (mis. Data HKI, Galeri KKN, Produk)..."
                    autocomplete="off"
                >
                <button type="button" @click="close()" class="unisla-cmd-kbd" style="cursor: pointer;">ESC</button>
            </div>

            <!-- Results List -->
            <div x-ref="menuList" class="unisla-cmd-list">
                <template x-if="filtered.length === 0">
                    <div style="padding: 2rem 1rem; text-align: center; font-size: 0.85rem; color: #94a3b8;">
                        Menu tidak ditemukan untuk "<span x-text="query"></span>".
                    </div>
                </template>

                <template x-for="(item, index) in filtered" :key="item.url + '-' + index">
                    <a
                        :href="item.url"
                        :data-index="index"
                        @mouseenter="selectedIndex = index"
                        @click="if (!$event.ctrlKey && !$event.metaKey && !$event.shiftKey) { $event.preventDefault(); navigate(item.url); }"
                        class="unisla-cmd-item"
                        :class="{ 'unisla-cmd-item-active': selectedIndex === index }"
                    >
                        <div style="display: flex; align-items: center; gap: 0.75rem; min-width: 0;">
                            <div
                                style="width: 2rem; height: 2rem; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0;"
                                :style="item.type === 'create'
                                    ? 'background: rgba(16, 185, 129, 0.14); color: #059669;'
                                    : 'background: rgba(100, 116, 139, 0.12); color: #475569;'"
                            >
                                <template x-if="item.type === 'create'">
                                    <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </template>
                                <template x-if="item.type !== 'create'">
                                    <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h10"></path>
                                    </svg>
                                </template>
                            </div>
                            <div style="min-width: 0;">
                                <div class="unisla-cmd-title" x-text="item.label"></div>
                                <div class="unisla-cmd-group" x-text="item.group"></div>
                            </div>
                        </div>

                        <span class="unisla-cmd-badge"
                            :class="{ 'unisla-cmd-badge-create': item.type === 'create' }"
                            x-text="item.type === 'create' ? 'Buat Baru' : 'Buka Menu'"></span>
                    </a>
                </template>
            </div>

            <!-- Footer Hints -->
            <div class="unisla-cmd-footer">
                <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                    <span><span class="unisla-cmd-kbd">↑</span> <span class="unisla-cmd-kbd">↓</span> Pilih</span>
                    <span><span class="unisla-cmd-kbd">Enter</span> Buka</span>
                    <span><span class="unisla-cmd-kbd">Esc</span> Tutup</span>
                </div>
                <span x-text="filtered.length + ' menu'"></span>
            </div>
        </div>
        </div>

        <!-- Modal Overlay Spinner Saat Mengalihkan Halaman -->
        <div
            x-show="isNavigating"
            style="display: none;"
            class="unisla-cmd-loader-backdrop"
            role="status"
            aria-label="Memuat halaman"
        >
            <div class="unisla-cmd-spinner"></div>
        </div>
    </div>
@endif
