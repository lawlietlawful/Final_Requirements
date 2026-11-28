<div class="container-fluid px-2 px-lg-3 pt-2">
    <!-- Top Error Alert -->
    @if ($errorMessage)
        <div class="alert alert-danger alert-dismissible fade show shadow-sm d-flex align-items-center mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
            <div class="flex-grow-1">{{ $errorMessage }}</div>
            <button type="button" class="btn-close" wire:click="$set('errorMessage', '')"></button>
        </div>
    @endif

    <div class="row g-3 pos-container">
        <!-- ===================================================================
             LEFT PANEL: PRODUCT CATALOG (SEARCH, CATEGORY TABS, GRID)
             =================================================================== -->
        <div class="col-12 col-lg-7 col-xl-8 d-flex flex-column h-100">
            <!-- Search & Filter Controls -->
            <div class="card border-0 shadow-sm p-3 mb-3 bg-white">
                <!-- POS Controls Toolbar -->
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge badge-neutral px-2 py-1">
                            <i class="bi bi-terminal me-1"></i> POS Register
                        </span>
                        <span class="text-muted small d-none d-sm-inline">&bull; <strong>{{ $products->count() }}</strong> items</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <!-- Sound Toggle -->
                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-1" title="Toggle audio feedback">
                            <input class="form-check-input" type="checkbox" id="soundEffectsToggle" checked>
                            <label class="form-check-label small text-muted" for="soundEffectsToggle">
                                <span class="d-none d-md-inline">Audio</span>
                            </label>
                        </div>
                        <!-- Shortcuts Modal Trigger -->
                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 small d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#shortcutsModal" title="View keyboard shortcuts (F1 or ?)">
                            <i class="bi bi-keyboard"></i> <span class="d-none d-md-inline">Shortcuts</span> <span class="badge badge-neutral small">F1</span>
                        </button>
                    </div>
                </div>

                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md-7">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" 
                                   id="posSearchInput"
                                   wire:model.live.debounce.250ms="search" 
                                   class="form-control border-start-0 ps-0" 
                                   placeholder="Search menu items [F2 or /]..." 
                                   autocomplete="off">
                            @if (!empty($search))
                                <button class="btn btn-outline-secondary border-start-0" type="button" wire:click="$set('search', '')">
                                    <i class="bi bi-x"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-md-5 text-md-end text-muted small">
                        <span>Active Category: <strong>{{ $selectedCategory === 'all' ? 'All Items' : ($categories->firstWhere('category_id', $selectedCategory)->category_name ?? 'Filtered') }}</strong></span>
                    </div>
                </div>

                <!-- Category Tabs -->
                <div class="mt-2 pt-2 border-top">
                    <div class="nav nav-pills category-pills flex-nowrap overflow-auto py-1">
                        <a href="#" 
                           wire:click.prevent="setCategory('all')" 
                           class="nav-link category-tab {{ $selectedCategory === 'all' ? 'active' : '' }}">
                            <i class="bi bi-grid-fill me-1"></i> All Categories
                        </a>
                        @foreach ($categories as $cat)
                            <a href="#" 
                               wire:click.prevent="setCategory('{{ $cat->category_id }}')" 
                               class="nav-link category-tab {{ $selectedCategory == $cat->category_id ? 'active' : '' }}">
                                {{ $cat->category_name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Product Grid (Scrollable) -->
            <div class="flex-grow-1 product-scroll-area">
                <div class="row g-2 g-sm-3">
                    @forelse ($products as $p)
                        @php
                            $isUnavailable = (!$p->is_available || $p->stock_qty <= 0);
                            $catName = strtolower($p->category->name ?? $p->category->category_name ?? '');
                            $prodName = strtolower($p->name ?? $p->product_name ?? '');

                            // Short, punchy category labels to fit card headers perfectly without truncation
                            $shortCat = match(true) {
                                str_contains($catName, 'soda') || str_contains($catName, 'beverage') => 'Beverages',
                                str_contains($catName, 'chip') || str_contains($catName, 'junk') => 'Chips & Snacks',
                                str_contains($catName, 'biscuit') || str_contains($catName, 'cracker') => 'Biscuits',
                                str_contains($catName, 'sweet') || str_contains($catName, 'space') => 'Quick Food',
                                default => ($p->category->name ?? $p->category->category_name ?? 'General'),
                            };

                            // Professional Bespoke Vector Product Graphic (100% vector SVG, zero AI-generated placeholders)
                            $svgContent = '';
                            $iconBg = '#f8fafc';
                            $iconBorder = '#e2e8f0';

                            if (str_contains($prodName, 'water')) {
                                $iconBg = '#f0f9ff';
                                $iconBorder = '#bae6fd';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="2" width="6" height="3" rx="1" fill="#0284c7" fill-opacity="0.2"/><path d="M10 5v2a3 3 0 0 1-3 3v10a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V10a3 3 0 0 1-3-3V5"/><path d="M7 14c1.5 1 3 1 5 0s3.5-1 5 0" stroke-width="1.4"/></svg>';
                            } elseif (str_contains($prodName, 'coke') || str_contains($prodName, 'cola')) {
                                $iconBg = '#fef2f2';
                                $iconBorder = '#fecaca';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="4" width="12" height="17" rx="3" fill="#dc2626" fill-opacity="0.15"/><ellipse cx="12" cy="4" rx="6" ry="1.5" stroke="#b91c1c" fill="#fecaca"/><path d="M10.5 3.5h3"/><path d="M6 10c2-1 4 1 6 0s4 1 6 0" stroke-width="1.4" stroke="#ef4444"/><path d="M6 14c2-1 4 1 6 0s4 1 6 0" stroke-width="1.4" stroke="#ef4444"/><ellipse cx="12" cy="20" rx="6" ry="1" stroke="#b91c1c"/></svg>';
                            } elseif (str_contains($prodName, 'royal')) {
                                $iconBg = '#fff7ed';
                                $iconBorder = '#fed7aa';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="4" width="12" height="17" rx="3" fill="#ea580c" fill-opacity="0.15"/><ellipse cx="12" cy="4" rx="6" ry="1.5" stroke="#c2410c" fill="#ffedd5"/><circle cx="12" cy="12.5" r="3.5" fill="#ea580c" fill-opacity="0.25"/><path d="M12 9v7M8.5 12.5h7" stroke="#ea580c" stroke-width="1.2"/><ellipse cx="12" cy="20" rx="6" ry="1" stroke="#c2410c"/></svg>';
                            } elseif (str_contains($prodName, 'sprite')) {
                                $iconBg = '#f0fdf4';
                                $iconBorder = '#bbf7d0';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="4" width="12" height="17" rx="3" fill="#16a34a" fill-opacity="0.15"/><ellipse cx="12" cy="4" rx="6" ry="1.5" stroke="#15803d" fill="#dcfce7"/><path d="M12 9.5l1 2 2 1-2 1-1 2-1-2-2-1 2-1z" fill="#22c55e" stroke="#15803d" stroke-width="1"/><ellipse cx="12" cy="20" rx="6" ry="1" stroke="#15803d"/></svg>';
                            } elseif (str_contains($prodName, 'piattos')) {
                                $iconBg = '#fefce8';
                                $iconBorder = '#fef08a';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12,2 21,7.5 21,16.5 12,22 3,16.5 3,7.5" fill="#f59e0b" fill-opacity="0.25"/><circle cx="9.5" cy="10" r="1.2" fill="#d97706"/><circle cx="14.5" cy="9.5" r="1.2" fill="#d97706"/><circle cx="12" cy="14.5" r="1.4" fill="#d97706"/><circle cx="8" cy="14" r="0.8" fill="#d97706"/><circle cx="16" cy="14" r="0.8" fill="#d97706"/></svg>';
                            } elseif (str_contains($prodName, 'mang juan')) {
                                $iconBg = '#fef2f2';
                                $iconBorder = '#fecaca';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#b91c1c" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14c2-5 7-7 11-4s3 7 0 9-7 2-9-1" fill="#ea580c" fill-opacity="0.2"/><path d="M12 5c2-2 5-1 5 2 0 4-4 8-7 10" stroke="#dc2626" stroke-width="2.2" stroke-linecap="round"/><path d="M17 5c1-2 3-2 4-2" stroke="#16a34a" stroke-width="1.8" stroke-linecap="round"/></svg>';
                            } elseif (str_contains($prodName, 'oishi')) {
                                $iconBg = '#fff7ed';
                                $iconBorder = '#fed7aa';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 16c0-6 4-11 11-11a5 5 0 0 1 5 5c0 4-3 7-7 7-3 0-6-1-9-1z" fill="#f97316" fill-opacity="0.25"/><path d="M10 8c2 2 3 5 3 7"/><path d="M14 7c1 2 2 4 1 7"/><circle cx="18" cy="8" r="1" fill="#ea580c"/><path d="M4 18l-2 2M5 14l-3 1" stroke-width="1.4"/></svg>';
                            } elseif (str_contains($prodName, 'chippy')) {
                                $iconBg = '#fff7ed';
                                $iconBorder = '#fed7aa';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#c2410c" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18c3-10 11-13 16-8s0 10-6 10-7-1-10-2z" fill="#ea580c" fill-opacity="0.22"/><path d="M8 12c2 1 4 2 6 2"/><path d="M10 9c2 1 4 2 5 2"/><path d="M14 4c0 2-1 3-2 4 1 0 2-1 2-2 1 1 2 3 1 5" stroke="#ea580c" stroke-width="1.5"/></svg>';
                            } elseif (str_contains($prodName, 'nova')) {
                                $iconBg = '#fefce8';
                                $iconBorder = '#fef08a';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ca8a04" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 15c2-6 8-11 14-8s3 9-1 11-9 1-13-3z" fill="#eab308" fill-opacity="0.2"/><path d="M6 14c3 1 6 2 9 0"/><path d="M8 11c3 1 5 1 8-1"/><path d="M17 4l-4 6M15 4l1 3M17 6l-2 2M13 7l2 1" stroke="#ca8a04" stroke-width="1.4" stroke-linecap="round"/></svg>';
                            } elseif (str_contains($prodName, 'skyflakes') || str_contains($prodName, 'cracker') || str_contains($catName, 'biscuit')) {
                                $iconBg = '#fefce8';
                                $iconBorder = '#fef08a';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2" fill="#f59e0b" fill-opacity="0.2"/><line x1="9" y1="5" x2="9" y2="19" stroke-dasharray="1 2"/><line x1="15" y1="5" x2="15" y2="19" stroke-dasharray="1 2"/><circle cx="6" cy="9" r="0.8" fill="#d97706"/><circle cx="6" cy="15" r="0.8" fill="#d97706"/><circle cx="12" cy="9" r="0.8" fill="#d97706"/><circle cx="12" cy="15" r="0.8" fill="#d97706"/><circle cx="18" cy="9" r="0.8" fill="#d97706"/><circle cx="18" cy="15" r="0.8" fill="#d97706"/></svg>';
                            } elseif (str_contains($prodName, 'fudgee') || str_contains($prodName, 'cake')) {
                                $iconBg = '#faf5ff';
                                $iconBorder = '#e9d5ff';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#7e22ce" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="7" width="16" height="10" rx="3" fill="#6b21a8" fill-opacity="0.2"/><path d="M5 10c2-1 3 1 5 0s3-1 5 0 3-1 4 0" stroke="#7e22ce" stroke-width="1.6"/><path d="M5 14c2-1 3 1 5 0s3-1 5 0 3-1 4 0" stroke="#9333ea" stroke-width="1.4"/><line x1="4" y1="12" x2="20" y2="12" stroke="#a855f7" stroke-width="0.8" stroke-dasharray="2 2"/></svg>';
                            } elseif (str_contains($prodName, 'noodle') || str_contains($prodName, 'cup') || str_contains($prodName, 'space')) {
                                $iconBg = '#faf5ff';
                                $iconBorder = '#e9d5ff';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#6d28d9" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8l1.5 11a2 2 0 0 0 2 1.8h5a2 2 0 0 0 2-1.8L18 8" fill="#7c3aed" fill-opacity="0.2"/><ellipse cx="12" cy="8" rx="6" ry="2" fill="#ddd6fe" stroke="#6d28d9"/><line x1="7.5" y1="13" x2="16.5" y2="13" stroke="#8b5cf6" stroke-width="1.2"/><path d="M9 5c0-1.5 1-2 0-3" stroke="#8b5cf6" stroke-width="1.4" stroke-linecap="round"/><path d="M12 5.5c0-1.5 1-2.5 0-3.5" stroke="#7c3aed" stroke-width="1.4" stroke-linecap="round"/><path d="M15 5c0-1.5 1-2 0-3" stroke="#8b5cf6" stroke-width="1.4" stroke-linecap="round"/></svg>';
                            } else {
                                $iconBg = '#f1f5f9';
                                $iconBorder = '#cbd5e1';
                                $svgContent = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3" fill="#64748b" fill-opacity="0.15"/><path d="M3 9h18M9 21V9"/></svg>';
                            }
                        @endphp
                        <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                            <div class="product-card p-3 shadow-sm h-100 d-flex flex-column justify-content-between {{ $isUnavailable ? 'disabled opacity-75' : '' }}"
                                 @if (!$isUnavailable) wire:click="addToCart({{ $p->id }})" onclick="window.playScannerBeep && window.playScannerBeep()" @endif
                                 title="{{ $isUnavailable ? 'Unavailable or Out of Stock' : 'Click to add to cart' }}"
                                 style="cursor: {{ $isUnavailable ? 'not-allowed' : 'pointer' }}; border-radius: 12px; transition: transform 0.15s ease, box-shadow 0.15s ease; min-height: 195px;">
                                <div>
                                    <!-- Card Header: Category & Live Warehouse Stock Badge -->
                                    <div class="d-flex justify-content-between align-items-center mb-2 gap-1 flex-nowrap">
                                        <span class="badge border small px-2 py-1 fw-semibold flex-shrink-0" 
                                              style="font-size: 0.68rem; background: #f8fafc; color: #475569; border-color: #e2e8f0; white-space: nowrap;">
                                            {{ $shortCat }}
                                        </span>
                                        @if (!$p->is_available)
                                            <span class="badge bg-secondary text-white small flex-shrink-0" style="font-size: 0.65rem;">Unavailable</span>
                                        @elseif ($p->stock_qty <= 0)
                                            <span class="badge bg-danger text-white small fw-bold px-2 py-1 flex-shrink-0" style="font-size: 0.65rem;">SOLD OUT</span>
                                        @elseif ($p->stock_qty <= 5)
                                            <span class="badge bg-danger-subtle text-danger border border-danger small fw-bold flex-shrink-0" style="font-size: 0.65rem;" title="Critical low stock">
                                              <i class="bi bi-fire"></i> {{ $p->stock_qty }} left
                                            </span>
                                        @elseif ($p->stock_qty <= 10)
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning small fw-semibold flex-shrink-0" style="font-size: 0.65rem;" title="Low stock warning">
                                              <i class="bi bi-clock-history"></i> Low: {{ $p->stock_qty }}
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success small flex-shrink-0" style="font-size: 0.65rem;">
                                                <i class="bi bi-box-seam me-1"></i>Stock: {{ $p->stock_qty }}
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Professional Vector Product Graphic & Details -->
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0" 
                                             style="width: 44px; height: 44px; background: {{ $iconBg }}; border: 1.5px solid {{ $iconBorder }};">
                                            {!! $svgContent !!}
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <h6 class="fw-bold text-dark text-truncate-2 mb-1" style="font-size: 0.88rem; min-height: 2.3em; line-height: 1.25;" title="{{ $p->name ?? $p->product_name }}">
                                                {{ $p->name ?? $p->product_name }}
                                            </h6>
                                            @if (!empty($p->inventoryProduct->sku))
                                                <span class="badge bg-light text-muted border py-0 px-1.5" style="font-size: 0.65rem; font-family: monospace;">{{ $p->inventoryProduct->sku }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer: Price & Add Button -->
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-auto">
                                    <div>
                                        <span class="text-muted d-block" style="font-size: 0.62rem; text-transform: uppercase; font-weight: 600; letter-spacing: 0.04em;">Price</span>
                                        <span class="product-card-price text-dark fw-bold fs-6">₱{{ number_format($p->price, 2) }}</span>
                                    </div>
                                    <button type="button" 
                                            wire:click.stop="addToCart({{ $p->id }})"
                                            class="btn btn-sm {{ $isUnavailable ? 'btn-secondary' : 'btn-primary' }} rounded-pill px-3 py-1.5 d-flex align-items-center gap-1 shadow-none" 
                                            style="font-size: 0.78rem; font-weight: 600;"
                                            {{ $isUnavailable ? 'disabled' : '' }}>
                                        <i class="bi bi-plus-lg"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-search text-muted display-4 d-block mb-2"></i>
                            <h5 class="text-muted">No menu items found.</h5>
                            <p class="text-muted small">Try a different search term or category filter.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ===================================================================
             RIGHT PANEL: ORDER CART & CHECKOUT
             =================================================================== -->
        <div class="col-12 col-lg-5 col-xl-4 h-100">
            <div class="cart-panel shadow-sm rounded-3 overflow-hidden bg-white border">
                <!-- Cart Header -->
                <div class="p-3 border-bottom d-flex align-items-center justify-content-between bg-light">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-receipt text-primary fs-5"></i>
                        <h6 class="fw-bold text-dark mb-0">Order Ticket</h6>
                        <span class="badge bg-primary rounded-pill small">{{ $itemCount }} {{ Str::plural('item', $itemCount) }}</span>
                    </div>
                    <button type="button" 
                            wire:click="clearCart" 
                            class="btn btn-outline-danger btn-sm py-1 px-2 small" 
                            {{ empty($cart) ? 'disabled' : '' }} 
                            title="Clear all cart items"
                            onclick="return confirm('Clear entire cart?') || event.stopImmediatePropagation()">
                        <i class="bi bi-trash3 me-1"></i> Clear
                    </button>
                </div>

                <!-- Order Type Selector: Dine-In vs Take-Out -->
                <div class="px-3 py-2 bg-white border-bottom">
                    <div class="btn-group btn-group-sm w-100" role="group">
                        <button type="button" 
                                wire:click="setOrderType('dine_in')" 
                                class="btn {{ $orderType === 'dine_in' ? 'btn-dark fw-bold' : 'btn-outline-secondary' }} py-1.5 d-flex align-items-center justify-content-center gap-1.5">
                            <i class="bi bi-shop"></i> Dine-In
                        </button>
                        <button type="button" 
                                wire:click="setOrderType('take_out')" 
                                class="btn {{ $orderType === 'take_out' ? 'btn-dark fw-bold' : 'btn-outline-secondary' }} py-1.5 d-flex align-items-center justify-content-center gap-1.5">
                            <i class="bi bi-bag-check"></i> Take-Out
                        </button>
                    </div>
                </div>

                <!-- Customer Name / Table Note -->
                <div class="px-3 pt-2 pb-2 bg-white border-bottom">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person"></i></span>
                        <input type="text" wire:model="customerName" class="form-control border-start-0 ps-0" placeholder="Customer Name or Note (Optional)">
                    </div>
                </div>

                <!-- Cart Items List (Scrollable) -->
                <div class="cart-scroll-area" style="max-height: 230px; overflow-y: auto;">
                    @forelse ($cart as $productId => $item)
                        <div class="cart-item d-flex align-items-center justify-content-between p-2.5 border-bottom gap-2" wire:key="cart-item-{{ $productId }}">
                            <div class="flex-grow-1 text-truncate pe-1">
                                <div class="fw-semibold text-truncate small mb-0.5 text-dark" title="{{ $item['name'] }}">{{ $item['name'] }}</div>
                                <div class="text-muted small" style="font-size: 0.72rem;">₱{{ number_format($item['price'], 2) }} each</div>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <button type="button" 
                                        wire:click="decreaseQty({{ $productId }})" 
                                        onclick="window.playScannerBeep && window.playScannerBeep()"
                                        class="btn btn-outline-secondary btn-sm qty-btn py-0 px-2" 
                                        style="font-size: 0.8rem; height: 26px;"
                                        title="Decrease">&minus;</button>
                                
                                <input type="number" 
                                       wire:change="updateQty({{ $productId }}, $event.target.value)" 
                                       class="qty-input form-control form-control-sm text-center py-0 px-1" 
                                       style="width: 44px; height: 26px; font-weight: 600;"
                                       value="{{ $item['qty'] }}" 
                                       min="1" 
                                       max="{{ $item['stock'] }}">
                                
                                <button type="button" 
                                        wire:click="increaseQty({{ $productId }})" 
                                        onclick="window.playScannerBeep && window.playScannerBeep()"
                                        class="btn btn-outline-secondary btn-sm qty-btn py-0 px-2" 
                                        style="font-size: 0.8rem; height: 26px;"
                                        {{ $item['qty'] >= $item['stock'] ? 'disabled' : '' }} 
                                        title="Increase">&plus;</button>
                            </div>
                            <div class="text-end ps-2" style="min-width: 80px;">
                                <div class="fw-bold text-dark small tabular-nums">₱{{ number_format($item['price'] * $item['qty'], 2) }}</div>
                                <button type="button" 
                                        wire:click="removeFromCart({{ $productId }})" 
                                        class="btn btn-link text-danger p-0 border-0 small text-decoration-none" 
                                        title="Remove">
                                    <i class="bi bi-trash3" style="font-size: 0.75rem;"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 my-auto px-3">
                            <div class="d-inline-flex align-items-center justify-content-center bg-light text-muted rounded-circle mb-2" style="width: 52px; height: 52px; font-size: 1.5rem;">
                                <i class="bi bi-basket2"></i>
                            </div>
                            <h6 class="fw-semibold text-secondary mb-1">Cart is Empty</h6>
                            <p class="text-muted small mb-0">Select items from the menu to start an order.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Discount Selector Drawer -->
                <div class="px-3 py-2 bg-light border-top border-bottom">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-semibold text-muted text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.04em;">Discount / Privilege</span>
                        @if ($discountType !== 'none')
                            <span class="badge bg-success-subtle text-success small fw-bold">20% Off (&minus;₱{{ number_format($discountAmount, 2) }})</span>
                        @endif
                    </div>
                    <div class="btn-group btn-group-sm w-100" role="group">
                        <button type="button" 
                                wire:click="setDiscountType('none')" 
                                class="btn {{ $discountType === 'none' ? 'btn-dark fw-semibold' : 'btn-outline-secondary' }} py-1" 
                                style="font-size: 0.72rem;">
                            Regular (0%)
                        </button>
                        <button type="button" 
                                wire:click="setDiscountType('student')" 
                                class="btn {{ $discountType === 'student' ? 'btn-success fw-bold' : 'btn-outline-success' }} py-1" 
                                style="font-size: 0.72rem;">
                            <i class="bi bi-mortarboard me-1"></i> Student (20%)
                        </button>
                        <button type="button" 
                                wire:click="setDiscountType('senior')" 
                                class="btn {{ $discountType === 'senior' ? 'btn-info fw-bold text-dark' : 'btn-outline-info' }} py-1" 
                                style="font-size: 0.72rem;">
                            <i class="bi bi-person-heart me-1"></i> Senior/PWD (20%)
                        </button>
                    </div>
                </div>

                <!-- Cart Summary & Checkout -->
                <div class="cart-summary p-3 bg-white">
                    <!-- Subtotal & Discount Breakdown -->
                    <div class="d-flex justify-content-between text-muted small mb-1">
                        <span>Subtotal:</span>
                        <span class="tabular-nums fw-semibold">₱{{ number_format($subtotal, 2) }}</span>
                    </div>
                    @if ($discountAmount > 0)
                        <div class="d-flex justify-content-between text-success small mb-1 fw-semibold">
                            <span>{{ ucfirst($discountType) }} Discount (20%):</span>
                            <span class="tabular-nums">&minus;₱{{ number_format($discountAmount, 2) }}</span>
                        </div>
                    @endif

                    <!-- Grand Total -->
                    <div class="d-flex justify-content-between align-items-baseline mb-3 pt-2 border-top">
                        <span class="text-dark fw-bold" style="font-size: 0.88rem; letter-spacing: 0.03em;">TOTAL DUE</span>
                        <span class="grand-total-display text-primary fw-bold" style="font-size: 1.65rem;">₱{{ number_format($total, 2) }}</span>
                    </div>

                    <!-- Payment Method Toggle -->
                    <div class="mb-3">
                        <label class="tracking-wide-caps mb-1 d-block text-muted small fw-semibold text-uppercase" style="font-size: 0.68rem;">Payment Method</label>
                        <div class="btn-group w-100" role="group">
                            <button type="button" 
                                    id="payMethodCashBtn"
                                    wire:click="setPaymentMethod('cash')" 
                                    class="btn {{ $paymentMethod === 'cash' ? 'btn-primary fw-bold' : 'btn-outline-primary' }} py-2 d-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-cash-stack"></i> CASH <span class="badge {{ $paymentMethod === 'cash' ? 'badge-neutral bg-white text-dark' : 'badge-neutral' }} small ms-1">F4</span>
                            </button>
                            <button type="button" 
                                    id="payMethodGcashBtn"
                                    wire:click="setPaymentMethod('gcash')" 
                                    class="btn {{ $paymentMethod === 'gcash' ? 'btn-primary fw-bold' : 'btn-outline-primary' }} py-2 d-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-phone"></i> GCASH <span class="badge {{ $paymentMethod === 'gcash' ? 'badge-neutral bg-white text-dark' : 'badge-neutral' }} small ms-1">F8</span>
                            </button>
                        </div>
                    </div>

                    <!-- Cash Payment Section -->
                    @if ($paymentMethod === 'cash')
                        <div class="mb-2">
                            <label for="tenderedInput" class="tracking-wide-caps mb-1 d-block text-muted small fw-semibold text-uppercase" style="font-size: 0.68rem;">
                                Amount Tendered (₱) <span class="text-muted fw-normal lowercase ms-1">[Enter to Pay]</span>
                            </label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-white fw-bold text-dark border-end-0">₱</span>
                                <input type="number" 
                                       id="tenderedInput" 
                                       wire:model.live.debounce.150ms="amountTendered" 
                                       wire:keydown.enter="checkout"
                                       class="form-control form-control-lg fw-bold border-start-0 ps-0 tabular-nums" 
                                       placeholder="0.00" 
                                       step="any" 
                                       min="0">
                            </div>

                            <!-- Quick Cash Buttons -->
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                <button type="button" wire:click="setQuickCash('exact')" class="btn btn-sm quick-cash-btn flex-fill" style="font-size: 0.75rem;">Exact</button>
                                <button type="button" wire:click="setQuickCash('20')" class="btn btn-sm quick-cash-btn flex-fill" style="font-size: 0.75rem;">+20</button>
                                <button type="button" wire:click="setQuickCash('50')" class="btn btn-sm quick-cash-btn flex-fill" style="font-size: 0.75rem;">+50</button>
                                <button type="button" wire:click="setQuickCash('100')" class="btn btn-sm quick-cash-btn flex-fill" style="font-size: 0.75rem;">+100</button>
                                <button type="button" wire:click="setQuickCash('500')" class="btn btn-sm quick-cash-btn flex-fill" style="font-size: 0.75rem;">+500</button>
                                <button type="button" wire:click="setQuickCash('1000')" class="btn btn-sm quick-cash-btn flex-fill" style="font-size: 0.75rem;">+1000</button>
                            </div>
                        </div>

                        <!-- Live High-Visibility Change Display -->
                        @php
                            $tenderedFloat = (float)$amountTendered;
                        @endphp
                        @if ($tenderedFloat >= $total && $total > 0)
                            <div class="p-2.5 mb-3 rounded border d-flex justify-content-between align-items-center" style="background: #ecfdf5; border-color: #a7f3d0 !important;">
                                <span class="fw-bold text-success text-uppercase small" style="letter-spacing: 0.03em;">
                                    <i class="bi bi-cash-coin me-1"></i> Change Due:
                                </span>
                                <span class="fw-bold text-success fs-4 tabular-nums">₱{{ number_format($change, 2) }}</span>
                            </div>
                        @elseif ($tenderedFloat > 0 && $tenderedFloat < $total)
                            <div class="p-2.5 mb-3 rounded border d-flex justify-content-between align-items-center" style="background: #fff1f2; border-color: #fecdd3 !important;">
                                <span class="fw-bold text-danger text-uppercase small">
                                    <i class="bi bi-exclamation-octagon me-1"></i> Amount Short:
                                </span>
                                <span class="fw-bold text-danger fs-5 tabular-nums">₱{{ number_format($total - $tenderedFloat, 2) }}</span>
                            </div>
                        @else
                            <div class="d-flex justify-content-between align-items-center p-2 mb-3 bg-light rounded border">
                                <span class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">Change Due:</span>
                                <span class="fw-bold text-muted fs-6 tabular-nums">₱0.00</span>
                            </div>
                        @endif
                    @else
                        <!-- GCash Digital Payment Card with QR -->
                        <div class="card border shadow-sm mb-3 overflow-hidden">
                            <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-phone text-primary"></i>
                                    <span class="fw-semibold small">GCash Digital QR</span>
                                </div>
                                <span class="badge bg-primary-subtle text-primary border small">Scan to Pay</span>
                            </div>
                            <div class="card-body p-3 text-center bg-white">
                                <div class="bg-white p-2 d-inline-block rounded border mb-2">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ urlencode('GCASH://PAY?merchant=CANTEEN_DAWN&amount=' . number_format($total, 2, '.', '')) }}" 
                                         alt="GCash QR Code" 
                                         class="img-fluid" 
                                         style="width: 120px; height: 120px;"
                                         onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'120\' height=\'120\' viewBox=\'0 0 100 100\'><rect width=\'100\' height=\'100\' fill=\'%23f8f9fa\'/><text x=\'50\' y=\'55\' font-size=\'10\' text-anchor=\'middle\' fill=\'%230f172a\'>GCash QR</text></svg>'">
                                </div>
                                
                                <div class="fw-semibold text-dark small">CANTEEN DAWN POS</div>
                                <div class="text-muted" style="font-size: 0.72rem;">Account: <strong>0917-888-DAWN</strong></div>
                                
                                <div class="badge bg-primary text-white fs-6 mt-2 px-3 py-1 tabular-nums">
                                    ₱{{ number_format($total, 2) }}
                                </div>

                                <div class="mt-2 text-muted" style="font-size: 0.72rem;">
                                    Exact amount recorded automatically. Zero change.
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Checkout Button -->
                    @php
                        $canCheckout = !empty($cart) && $total > 0 && ($paymentMethod === 'gcash' || (float)$amountTendered >= $total);
                    @endphp
                    <button type="button" 
                            wire:click="checkout" 
                            wire:loading.attr="disabled" 
                            class="btn btn-success w-100 py-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" 
                            style="font-size: 1.02rem; border-radius: 10px;"
                            {{ !$canCheckout ? 'disabled' : '' }}>
                        <span wire:loading.remove wire:target="checkout">
                            <i class="bi bi-printer-fill fs-5"></i> COMPLETE ORDER & PRINT RECEIPT (F4)
                        </span>
                        <span wire:loading wire:target="checkout">
                            <span class="spinner-border spinner-border-sm me-2"></span> Processing Sale...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================
         STEP 1: SEAMLESS RECEIPT & NEXT CUSTOMER MODAL
         =================================================================== -->
    <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 440px;">
            <div class="modal-content shadow border-0">
                <div class="modal-header bg-dark text-white py-2.5 px-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <h6 class="modal-title fw-bold mb-0 text-white" id="receiptModalLabel">Order Completed Successfully</h6>
                    </div>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" wire:click="closeReceiptModal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-3 bg-light">
                    @if ($completedOrder)
                        <div id="modalReceiptArea" class="receipt-wrapper p-3 bg-white border rounded shadow-sm mx-auto">
                            <!-- Store Header -->
                            <div class="text-center mb-2">
                                <div class="receipt-title fw-bold text-dark fs-5">CANTEEN DAWN</div>
                                <div class="small text-muted text-uppercase" style="font-size: 0.72rem;">School Canteen &bull; Point of Sale</div>
                                <div class="small text-muted" style="font-size: 0.72rem;">Manila, Philippines</div>
                            </div>

                            <div class="receipt-divider my-2"></div>

                            <!-- Details -->
                            <div class="small lh-sm mb-2" style="font-size: 0.8rem;">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Receipt No:</span>
                                    <span class="fw-bold">{{ $completedOrder->receipt_no ?? ('#ORD-' . str_pad($completedOrder->id, 5, '0', STR_PAD_LEFT)) }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Order Type:</span>
                                    <span class="badge bg-dark text-white text-uppercase" style="font-size: 0.68rem;">{{ str_replace('_', ' ', $completedOrder->order_type ?? 'dine_in') }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Date & Time:</span>
                                    <span>{{ $completedOrder->sold_at ? \Carbon\Carbon::parse($completedOrder->sold_at)->format('M d, Y h:i A') : now()->format('M d, Y h:i A') }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Cashier:</span>
                                    <span>{{ $completedOrder->cashier->name ?? Auth::user()->name ?? 'Cashier' }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Customer:</span>
                                    <span>{{ $completedOrder->notes ?: 'Walk-in Customer' }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Status:</span>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle text-uppercase">{{ $completedOrder->status }}</span>
                                </div>
                            </div>

                            <div class="receipt-divider my-2"></div>

                            <!-- Items Table -->
                            <table class="w-100 receipt-table small mb-2" style="font-size: 0.8rem;">
                                <thead>
                                    <tr class="border-bottom border-dark">
                                        <th class="text-start pb-1">Item</th>
                                        <th class="text-center pb-1">Qty</th>
                                        <th class="text-end pb-1">Price</th>
                                        <th class="text-end pb-1">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($completedOrder->orderItems as $item)
                                        <tr>
                                            <td class="text-start pe-1">{{ $item->item_name ?? $item->product->name ?? 'Item' }}</td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                                            <td class="text-end fw-semibold">{{ number_format($item->line_total ?? ($item->unit_price * $item->quantity), 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="receipt-divider my-2"></div>

                            <!-- Financial Summary -->
                            <div class="small lh-base" style="font-size: 0.82rem;">
                                <div class="d-flex justify-content-between text-muted">
                                    <span>Subtotal:</span>
                                    <span class="tabular-nums">₱{{ number_format($completedOrder->subtotal, 2) }}</span>
                                </div>
                                @if (($completedOrder->discount ?? 0) > 0)
                                    <div class="d-flex justify-content-between text-success fw-semibold">
                                        <span>Discount:</span>
                                        <span class="tabular-nums">&minus;₱{{ number_format($completedOrder->discount, 2) }}</span>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between fs-6 fw-bold text-dark my-1 border-top pt-1">
                                    <span>TOTAL AMOUNT:</span>
                                    <span class="text-success">₱{{ number_format($completedOrder->total ?? $completedOrder->total_amount, 2) }}</span>
                                </div>

                                <div class="d-flex justify-content-between text-muted">
                                    <span>Payment Method:</span>
                                    <span class="text-uppercase fw-semibold text-dark">{{ $completedOrder->payment->method ?? $completedOrder->payment->payment_method ?? 'cash' }}</span>
                                </div>

                                <div class="d-flex justify-content-between text-muted">
                                    <span>Amount Paid:</span>
                                    <span class="fw-semibold text-dark">₱{{ number_format($completedOrder->payment->amount_tendered ?? $completedOrder->payment->amount_paid ?? $completedOrder->total, 2) }}</span>
                                </div>

                                <div class="d-flex justify-content-between text-muted">
                                    <span>Change Given:</span>
                                    <span class="fw-bold text-primary">₱{{ number_format($completedOrder->payment->change_given ?? $completedOrder->payment->change_amount ?? 0, 2) }}</span>
                                </div>
                            </div>

                            <div class="receipt-divider my-2"></div>

                            <!-- Receipt Verification QR Code -->
                            <div class="text-center my-2">
                                <div class="bg-white p-1 d-inline-block border">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data={{ urlencode(route('receipt.show', $completedOrder->id)) }}" 
                                         alt="Receipt QR" 
                                         style="width: 95px; height: 95px;" 
                                         class="img-fluid"
                                         onerror="this.style.display='none'">
                                </div>
                                <div class="text-muted mt-1" style="font-size: 0.68rem;">
                                    Scan to verify digital receipt<br>
                                    <span class="font-monospace text-secondary">{{ $completedOrder->receipt_no ?? ('#ORD-' . str_pad($completedOrder->id, 5, '0', STR_PAD_LEFT)) }}</span>
                                </div>
                            </div>

                            <div class="receipt-divider my-2"></div>

                            <div class="text-center text-muted small mt-2" style="font-size: 0.72rem;">
                                <p class="mb-0 fw-bold">THANK YOU FOR YOUR PURCHASE!</p>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <span class="spinner-border text-primary"></span>
                            <p class="text-muted small mt-2">Loading receipt...</p>
                        </div>
                    @endif

                    <!-- Printing & Full page options -->
                    <div class="d-flex justify-content-between align-items-center mt-3 px-1">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="autoPrintReceipt">
                            <label class="form-check-label small text-muted" for="autoPrintReceipt">
                                Auto-print on checkout
                            </label>
                        </div>
                        @if ($completedOrder)
                            <a href="{{ route('receipt.show', $completedOrder->order_id) }}" target="_blank" class="small text-decoration-none">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Full page view
                            </a>
                        @endif
                    </div>
                </div>

                <div class="modal-footer bg-white border-top p-2 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary d-flex align-items-center gap-1" onclick="printReceiptModal()">
                        <i class="bi bi-printer-fill"></i> Print Thermal Receipt
                    </button>
                    <button type="button" 
                            class="btn btn-success d-flex align-items-center gap-1 fw-bold px-4" 
                            data-bs-dismiss="modal" 
                            wire:click="closeReceiptModal">
                        Next Customer <i class="bi bi-arrow-right-circle-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================
         KEYBOARD SHORTCUTS REFERENCE MODAL
         =================================================================== -->
    <div class="modal fade" id="shortcutsModal" tabindex="-1" aria-labelledby="shortcutsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <div class="modal-header bg-dark text-white py-2 px-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-keyboard-fill fs-5 text-warning"></i>
                        <h6 class="modal-title fw-bold mb-0" id="shortcutsModalLabel">Cashier POS Keyboard Shortcuts</h6>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 bg-light">
                    <p class="text-muted small mb-3">Operate the canteen cashier terminal quickly without reaching for the mouse:</p>
                    <div class="list-group list-group-flush shadow-sm rounded overflow-hidden">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 bg-white">
                            <div>
                                <i class="bi bi-search text-primary me-2"></i>
                                <span class="fw-semibold small">Focus Search Menu Bar</span>
                            </div>
                            <div>
                                <kbd class="bg-primary text-white px-2 py-1">F2</kbd> <span class="text-muted small">or</span> <kbd class="bg-light text-dark border px-2 py-1">/</kbd>
                            </div>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 bg-white">
                            <div>
                                <i class="bi bi-cash-stack text-success me-2"></i>
                                <span class="fw-semibold small">Select Cash & Focus Tendered</span>
                            </div>
                            <kbd class="bg-success text-white px-2 py-1">F4</kbd>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 bg-white">
                            <div>
                                <i class="bi bi-phone-fill text-primary me-2"></i>
                                <span class="fw-semibold small">Select GCash Digital Payment</span>
                            </div>
                            <kbd class="bg-primary text-white px-2 py-1">F8</kbd>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 bg-white">
                            <div>
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span class="fw-semibold small">Submit / Complete Order</span>
                            </div>
                            <kbd class="bg-dark text-white px-2 py-1">Enter</kbd>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 bg-white">
                            <div>
                                <i class="bi bi-x-circle text-danger me-2"></i>
                                <span class="fw-semibold small">Close Modals / Dismiss</span>
                            </div>
                            <kbd class="bg-secondary text-white px-2 py-1">Esc</kbd>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 bg-white">
                            <div>
                                <i class="bi bi-question-circle text-secondary me-2"></i>
                                <span class="fw-semibold small">Show This Shortcuts Help</span>
                            </div>
                            <div>
                                <kbd class="bg-secondary text-white px-2 py-1">F1</kbd> <span class="text-muted small">or</span> <kbd class="bg-light text-dark border px-2 py-1">?</kbd>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2 bg-white border-top">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // =========================================================================
    // WEB AUDIO API SOUND SYNTHESIS (Zero External Audio Dependencies)
    // =========================================================================
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    let posAudioCtx = null;

    function isPosSoundEnabled() {
        const toggle = document.getElementById('soundEffectsToggle');
        return toggle ? toggle.checked : true;
    }

    function getPosAudioContext() {
        if (!posAudioCtx && AudioContextClass) {
            posAudioCtx = new AudioContextClass();
        }
        if (posAudioCtx && posAudioCtx.state === 'suspended') {
            posAudioCtx.resume();
        }
        return posAudioCtx;
    }

    // Cashier scanner chirp on item addition or quantity change
    window.playScannerBeep = function() {
        if (!isPosSoundEnabled()) return;
        try {
            const ctx = getPosAudioContext();
            if (!ctx) return;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime); // 880Hz crisp beep
            gain.gain.setValueAtTime(0.12, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.08);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.08);
        } catch (e) {
            console.warn('Audio synthesis error:', e);
        }
    };

    // Melodious two-tone chime upon checkout completion
    window.playSuccessChime = function() {
        if (!isPosSoundEnabled()) return;
        try {
            const ctx = getPosAudioContext();
            if (!ctx) return;
            const now = ctx.currentTime;

            // Note 1: E5 (659Hz)
            const osc1 = ctx.createOscillator();
            const gain1 = ctx.createGain();
            osc1.type = 'triangle';
            osc1.frequency.setValueAtTime(659.25, now);
            gain1.gain.setValueAtTime(0.15, now);
            gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.22);
            osc1.connect(gain1);
            gain1.connect(ctx.destination);
            osc1.start(now);
            osc1.stop(now + 0.22);

            // Note 2: A5 (880Hz)
            const osc2 = ctx.createOscillator();
            const gain2 = ctx.createGain();
            osc2.type = 'triangle';
            osc2.frequency.setValueAtTime(880, now + 0.12);
            gain2.gain.setValueAtTime(0.18, now + 0.12);
            gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.40);
            osc2.connect(gain2);
            gain2.connect(ctx.destination);
            osc2.start(now + 0.12);
            osc2.stop(now + 0.40);
        } catch (e) {
            console.warn('Chime synthesis error:', e);
        }
    };

    // =========================================================================
    // SEAMLESS THERMAL RECEIPT PRINTING
    // =========================================================================
    function printReceiptModal() {
        const receiptContent = document.getElementById('modalReceiptArea');
        if (!receiptContent) return;

        const printFrame = document.createElement('iframe');
        printFrame.style.position = 'fixed';
        printFrame.style.right = '0';
        printFrame.style.bottom = '0';
        printFrame.style.width = '0';
        printFrame.style.height = '0';
        printFrame.style.border = '0';
        document.body.appendChild(printFrame);

        const doc = printFrame.contentWindow.document;
        doc.open();
        doc.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Receipt</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    @page { size: 80mm auto; margin: 3mm; }
                    body { font-family: 'Courier New', Courier, monospace; font-size: 12px; margin: 0; padding: 5px; color: #000; }
                    .receipt-divider { border-top: 1px dashed #444; margin: 6px 0; }
                    table { width: 100%; border-collapse: collapse; font-size: 11px; }
                    th, td { padding: 2px 0; }
                    .text-end { text-align: right; }
                    .text-center { text-align: center; }
                    .fw-bold { font-weight: bold; }
                    .badge { border: 1px solid #000; padding: 1px 4px; font-size: 9px; }
                </style>
            </head>
            <body onload="window.print(); setTimeout(() => { window.frameElement.remove(); }, 1200);">
                ${receiptContent.innerHTML}
            </body>
            </html>
        `);
        doc.close();
    }

    // =========================================================================
    // KEYBOARD SHORTCUTS & EVENT LISTENERS
    // =========================================================================
    document.addEventListener('keydown', function(e) {
        const activeEl = document.activeElement;
        const isInput = activeEl && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'TEXTAREA' || activeEl.tagName === 'SELECT');

        // F1 or ? (outside input): Show shortcuts modal
        if (e.key === 'F1' || (e.key === '?' && !isInput)) {
            e.preventDefault();
            const modalEl = document.getElementById('shortcutsModal');
            if (modalEl) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
            return;
        }

        // F2 or / (outside input): Focus POS search box
        if (e.key === 'F2' || (e.key === '/' && !isInput)) {
            e.preventDefault();
            const searchInput = document.getElementById('posSearchInput');
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
            return;
        }

        // F4: Cash payment & focus amount tendered
        if (e.key === 'F4') {
            e.preventDefault();
            const cashBtn = document.getElementById('payMethodCashBtn');
            if (cashBtn) cashBtn.click();
            setTimeout(() => {
                const tendered = document.getElementById('tenderedInput');
                if (tendered) {
                    tendered.focus();
                    tendered.select();
                }
            }, 120);
            return;
        }

        // F8: GCash payment
        if (e.key === 'F8') {
            e.preventDefault();
            const gcashBtn = document.getElementById('payMethodGcashBtn');
            if (gcashBtn) gcashBtn.click();
            return;
        }

        // Escape: Close modals or blur inputs
        if (e.key === 'Escape') {
            const receiptModalEl = document.getElementById('receiptModal');
            if (receiptModalEl && receiptModalEl.classList.contains('show')) {
                const inst = bootstrap.Modal.getInstance(receiptModalEl);
                if (inst) inst.hide();
                return;
            }
            const shortcutsModalEl = document.getElementById('shortcutsModal');
            if (shortcutsModalEl && shortcutsModalEl.classList.contains('show')) {
                const inst = bootstrap.Modal.getInstance(shortcutsModalEl);
                if (inst) inst.hide();
                return;
            }
            if (isInput) {
                activeEl.blur();
            }
        }
    });

    // =========================================================================
    // INITIALIZATION & LIVEWIRE HOOKS
    // =========================================================================
    document.addEventListener('livewire:init', () => {
        // Auto-print preference persistence
        const autoPrintCheckbox = document.getElementById('autoPrintReceipt');
        if (autoPrintCheckbox) {
            autoPrintCheckbox.checked = localStorage.getItem('canteen_autoprint') === 'true';
            autoPrintCheckbox.addEventListener('change', (e) => {
                localStorage.setItem('canteen_autoprint', e.target.checked);
            });
        }

        // Sound effects preference persistence
        const soundToggle = document.getElementById('soundEffectsToggle');
        if (soundToggle) {
            soundToggle.checked = localStorage.getItem('canteen_sound_enabled') !== 'false';
            soundToggle.addEventListener('change', (e) => {
                localStorage.setItem('canteen_sound_enabled', e.target.checked);
            });
        }

        // Handle completed order event
        Livewire.on('order-completed', (data) => {
            // Play melodious success chime
            window.playSuccessChime();

            // Display receipt modal
            const modalEl = document.getElementById('receiptModal');
            if (modalEl) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
                if (autoPrintCheckbox && autoPrintCheckbox.checked) {
                    setTimeout(() => {
                        printReceiptModal();
                    }, 500);
                }
            }
        });
    });
</script>

