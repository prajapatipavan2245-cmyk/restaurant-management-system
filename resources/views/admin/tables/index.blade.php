@extends('layouts.app')

@section('title', 'Tables')

@push('styles')
<style>
/* ─── PAGE HEADER ─── */
.tbl-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:18px; flex-wrap:wrap; gap:10px; }
.tbl-title { font-size:18px; font-weight:600; color:var(--ink); letter-spacing:-0.01em; }
.tbl-sub { font-size:12px; color:var(--ink-4); margin-top:2px; }
.tbl-actions { display:flex; gap:8px; }
.btn-outline { display:inline-flex; align-items:center; gap:6px; padding:7px 13px; border-radius:6px; border:1px solid var(--line); background:var(--surface); font-size:12px; font-weight:500; color:var(--ink-2); cursor:pointer; text-decoration:none; transition:background .1s,border-color .1s; }
.btn-outline:hover { background:var(--canvas); border-color:var(--ink-4); }
.btn-fill { display:inline-flex; align-items:center; gap:6px; padding:7px 13px; border-radius:6px; border:none; background:var(--blue); font-size:12px; font-weight:500; color:#fff; cursor:pointer; text-decoration:none; transition:background .1s; }
.btn-fill:hover { background:#1D4ED8; }
.btn-outline svg, .btn-fill svg { width:13px; height:13px; }

/* ─── STATS ROW ─── */
.tbl-stat-row { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:16px; }
@media(max-width:768px){ .tbl-stat-row{grid-template-columns:repeat(2,1fr);} }
.tbl-stat { background:var(--surface); border:1px solid var(--line); border-radius:10px; padding:13px 16px; position:relative; overflow:hidden; }
.tbl-stat::before { content:''; position:absolute; top:0; left:0; bottom:0; width:3px; }
.stat-blue::before   { background:var(--blue); }
.stat-green::before  { background:var(--green); }
.stat-red::before    { background:var(--red); }
.stat-amber::before  { background:var(--amber); }
.tbl-stat-label { font-size:11px; color:var(--ink-3); text-transform:uppercase; letter-spacing:0.04em; font-weight:500; }
.tbl-stat-value { font-size:22px; font-weight:700; font-family:var(--mono); margin-top:4px; line-height:1; }
.val-blue  { color:var(--blue); }
.val-green { color:var(--green); }
.val-red   { color:var(--red); }
.val-amber { color:var(--amber); }

/* ─── TOOLBAR PANEL ─── */
.tbl-toolbar { background:var(--surface); border:1px solid var(--line); border-radius:10px; padding:12px 16px; margin-bottom:16px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; }
.tbl-search-group { display:flex; align-items:center; gap:8px; }
.tbl-search-input {
    width: 220px;
    padding: 7px 12px 7px 32px;
    border-radius: 7px;
    border: 1px solid var(--line);
    background: var(--canvas);
    font-size: 12.5px;
    color: var(--ink);
}
.tbl-search-wrap { position: relative; }
.tbl-search-wrap svg { position:absolute; left:10px; top:50%; transform:translateY(-50%); width:14px; height:14px; color:var(--ink-4); pointer-events:none; }
.tbl-search-input:focus { outline:none; border-color:var(--blue); background:var(--surface); }
.tbl-clear-btn { font-size:11.5px; color:var(--ink-4); background:none; border:none; cursor:pointer; }
.tbl-clear-btn:hover { color:var(--ink-2); }

.tbl-filter-group { display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
.tbl-filter-label { font-size:11px; color:var(--ink-4); margin-right:2px; }
.filter-chip {
    padding: 5px 11px;
    font-size: 11.5px;
    font-weight: 500;
    border-radius: 99px;
    border: 1px solid var(--line);
    background: var(--surface);
    color: var(--ink-3);
    cursor: pointer;
    transition: all .12s;
}
.filter-chip:hover { background: var(--canvas); }
.filter-chip.is-active { border-color: transparent; }
.chip-all.is-active     { background:var(--ink); color:#fff; }
.chip-available.is-active { background:var(--green-bg); color:var(--green); border-color:#A7F3D0; }
.chip-occupied.is-active  { background:var(--red-bg); color:var(--red); border-color:#FECACA; }
.chip-reserved.is-active  { background:var(--amber-bg); color:var(--amber); border-color:#FDE68A; }
.chip-maintenance.is-active { background:var(--line-2); color:var(--ink-3); border-color:var(--line); }

/* ─── MAIN PANEL ─── */
.tbl-panel { background:var(--surface); border:1px solid var(--line); border-radius:10px; padding:18px; }

/* ─── FLASH ─── */
.tbl-flash { display:flex; align-items:center; justify-content:space-between; gap:10px; padding:10px 14px; border-radius:7px; font-size:12.5px; margin-bottom:14px; border:1px solid; }
.tbl-flash svg { width:14px; height:14px; flex-shrink:0; }
.flash-ok  { background:var(--green-bg); border-color:#A7F3D0; color:#065F46; }
.flash-bad { background:var(--red-bg); border-color:#FECACA; color:#991B1B; }
.tbl-flash-close { background:none; border:none; cursor:pointer; color:inherit; opacity:.6; }
.tbl-flash-close:hover { opacity:1; }
.tbl-flash-close svg { width:13px; height:13px; }

/* ─── TABLE GRID ─── */
.tables-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(252px, 1fr)); gap:12px; }

.table-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 10px;
    overflow: hidden;
    transition: box-shadow .15s ease, transform .15s ease, background .15s ease;
}
.table-card:hover { box-shadow: 0 4px 14px rgba(15,23,42,0.07); transform: translateY(-1px); }

.table-card.tint-available   { background: rgba(5,150,105,0.045); border-color: rgba(5,150,105,0.18); }
.table-card.tint-occupied    { background: rgba(220,38,38,0.04);  border-color: rgba(220,38,38,0.16); }
.table-card.tint-reserved    { background: rgba(217,119,6,0.045); border-color: rgba(217,119,6,0.18); }
.table-card.tint-maintenance { background: rgba(100,116,139,0.04); border-color: rgba(100,116,139,0.16); }

.tc-accent { height: 3px; width: 100%; }
.accent-available   { background: var(--green); }
.accent-occupied    { background: var(--red); }
.accent-reserved    { background: var(--amber); }
.accent-maintenance { background: var(--ink-4); }

.tc-body { padding: 14px 16px; }
.tc-head { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 10px; }
.tc-name-row { display:flex; align-items:center; gap:7px; }
.tc-name { font-size:16px; font-weight:700; color:var(--ink); font-family:var(--mono); letter-spacing:-0.01em; }
.tc-free-tag {
    font-size: 9px; font-weight:700; letter-spacing:0.05em;
    padding: 1px 6px; border-radius: 99px;
    background: var(--green-bg); color: var(--green);
    border: 1px solid #A7F3D0;
}

.tc-meta { margin-top: 6px; display:flex; flex-direction:column; gap:3px; }
.tc-meta-item { font-size: 11.5px; color: var(--ink-3); display:flex; align-items:center; gap:5px; }
.tc-meta-item svg { width: 12px; height: 12px; color: var(--ink-4); flex-shrink:0; }

.tc-status-pill {
    padding: 3px 10px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border: 1px solid;
    white-space: nowrap;
    flex-shrink: 0;
}
.pill-available   { background: var(--green-bg); color: var(--green); border-color: #A7F3D0; }
.pill-occupied    { background: var(--red-bg);   color: var(--red);   border-color: #FECACA; }
.pill-reserved    { background: var(--amber-bg); color: var(--amber); border-color: #FDE68A; }
.pill-maintenance { background: var(--line-2);   color: var(--ink-3); border-color: var(--line); }

/* QR placeholder */
.tc-qr-block { margin: 12px 0; display:flex; justify-content:center; }
.tc-qr-box {
    width: 56px; height: 56px;
    background: var(--canvas);
    border: 1px solid var(--line);
    border-radius: 8px;
    display:flex; align-items:center; justify-content:center;
}
.tc-qr-box svg { width: 30px; height: 30px; color: var(--ink-4); }

/* Status switcher */
.tc-status-switch { display:flex; align-items:center; gap:4px; border-top:1px solid var(--line-2); padding-top:10px; }
.status-btn {
    width: 26px; height: 26px;
    border-radius: 6px;
    border: 1px solid transparent;
    background: transparent;
    display: flex; align-items:center; justify-content:center;
    cursor: pointer;
    transition: background .12s;
}
.status-btn svg { width: 14px; height: 14px; }
.status-btn.sb-green  { color: var(--green); }
.status-btn.sb-green:hover, .status-btn.sb-green.is-on  { background: var(--green-bg); border-color: #A7F3D0; }
.status-btn.sb-red    { color: var(--red); }
.status-btn.sb-red:hover, .status-btn.sb-red.is-on      { background: var(--red-bg); border-color: #FECACA; }
.status-btn.sb-amber  { color: var(--amber); }
.status-btn.sb-amber:hover, .status-btn.sb-amber.is-on  { background: var(--amber-bg); border-color: #FDE68A; }
.status-btn.sb-gray   { color: var(--ink-3); }
.status-btn.sb-gray:hover, .status-btn.sb-gray.is-on    { background: var(--line-2); border-color: var(--line); }

.tc-row-actions { display:flex; align-items:center; gap:2px; margin-left:auto; }
.row-action-btn {
    width: 26px; height: 26px;
    border-radius: 6px;
    border: none;
    background: transparent;
    display: flex; align-items:center; justify-content:center;
    cursor: pointer;
    color: var(--ink-4);
    text-decoration: none;
    transition: background .12s, color .12s;
}
.row-action-btn svg { width: 14px; height: 14px; }
.row-action-btn:hover { background: var(--canvas); color: var(--ink-2); }
.row-action-btn.danger:hover { background: var(--red-bg); color: var(--red); }
.row-action-btn.qr:hover { background: var(--blue-bg); color: var(--blue); }

.tc-actions-row { display:flex; align-items:center; gap:4px; }

/* ─── EMPTY STATE ─── */
.tbl-empty { grid-column: 1 / -1; text-align:center; padding: 56px 20px; }
.tbl-empty svg { width: 40px; height: 40px; color: var(--line); margin: 0 auto 12px; }
.tbl-empty p:first-of-type { font-size: 13px; color: var(--ink-2); font-weight: 500; }
.tbl-empty p:last-of-type { font-size: 12px; color: var(--ink-4); margin-top: 3px; }
.tbl-empty a { display:inline-block; margin-top: 14px; }

/* ─── FOOTER ─── */
.tbl-footer { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; margin-top:16px; padding-top:14px; border-top:1px solid var(--line); }
.tbl-footer-text { font-size: 12px; color: var(--ink-4); }
.tbl-footer-text span { font-weight:600; color: var(--ink-2); font-family: var(--mono); }
.tbl-refresh-btn { display:flex; align-items:center; gap:5px; font-size:12px; font-weight:500; color:var(--blue); background:none; border:none; cursor:pointer; }
.tbl-refresh-btn svg { width:13px; height:13px; }
.tbl-refresh-btn:hover { text-decoration: underline; }
.spin { animation: tblSpin 0.8s linear infinite; }
@keyframes tblSpin { from{transform:rotate(0)} to{transform:rotate(360deg)} }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="tbl-header">
    <div>
        <div class="tbl-title">Table Management</div>
        <div class="tbl-sub">{{ $tables->count() }} tables across the floor</div>
    </div>
    <div class="tbl-actions">
        <button onclick="generateAllQR()" class="btn-outline">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            Generate QR codes
        </button>
        <a href="{{ route('tables.create') }}" class="btn-fill">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add table
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="tbl-stat-row">
    <div class="tbl-stat stat-blue">
        <div class="tbl-stat-label">Total Tables</div>
        <div class="tbl-stat-value val-blue">{{ $tables->count() }}</div>
    </div>
    <div class="tbl-stat stat-green">
        <div class="tbl-stat-label">Available</div>
        <div class="tbl-stat-value val-green">{{ $tables->where('status', 'available')->count() }}</div>
    </div>
    <div class="tbl-stat stat-red">
        <div class="tbl-stat-label">Occupied</div>
        <div class="tbl-stat-value val-red">{{ $tables->where('status', 'occupied')->count() }}</div>
    </div>
    <div class="tbl-stat stat-amber">
        <div class="tbl-stat-label">Reserved</div>
        <div class="tbl-stat-value val-amber">{{ $tables->where('status', 'reserved')->count() }}</div>
    </div>
</div>

{{-- Toolbar --}}
<div class="tbl-toolbar">
    <div class="tbl-search-group">
        <div class="tbl-search-wrap">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
            <input type="text" id="tableSearch" placeholder="Search tables..." class="tbl-search-input">
        </div>
        <button onclick="clearSearch()" class="tbl-clear-btn">Clear</button>
    </div>
    <div class="tbl-filter-group">
        <span class="tbl-filter-label">Filter:</span>
        <button onclick="filterTables('all')" class="filter-chip chip-all is-active" id="filter-all">All</button>
        <button onclick="filterTables('available')" class="filter-chip chip-available" id="filter-available">Available</button>
        <button onclick="filterTables('occupied')" class="filter-chip chip-occupied" id="filter-occupied">Occupied</button>
        <button onclick="filterTables('reserved')" class="filter-chip chip-reserved" id="filter-reserved">Reserved</button>
        <button onclick="filterTables('maintenance')" class="filter-chip chip-maintenance" id="filter-maintenance">Maintenance</button>
    </div>
</div>

{{-- Main panel --}}
<div class="tbl-panel">

    @if(session('success'))
    <div class="tbl-flash flash-ok">
        <div style="display:flex;align-items:center;gap:8px;">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
        <button onclick="this.parentElement.remove()" class="tbl-flash-close">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="tbl-flash flash-bad">
        <div style="display:flex;align-items:center;gap:8px;">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
        <button onclick="this.parentElement.remove()" class="tbl-flash-close">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    @endif

    <div class="tables-grid" id="tablesGrid">
        @forelse($tables as $table)
        <div class="table-card
             @if($table->status == 'available') tint-available
             @elseif($table->status == 'occupied') tint-occupied
             @elseif($table->status == 'reserved') tint-reserved
             @else tint-maintenance @endif"
             data-status="{{ $table->status }}"
             data-table-number="{{ $table->table_number }}"
             data-location="{{ $table->location ?? '' }}">

            <div class="tc-accent
                @if($table->status == 'available') accent-available
                @elseif($table->status == 'occupied') accent-occupied
                @elseif($table->status == 'reserved') accent-reserved
                @else accent-maintenance @endif">
            </div>

            <div class="tc-body">
                <div class="tc-head">
                    <div>
                        <div class="tc-name-row">
                            <span class="tc-name">{{ $table->table_number }}</span>
                            @if($table->status == 'available')
                                <span class="tc-free-tag">FREE</span>
                            @endif
                        </div>
                        <div class="tc-meta">
                            <span class="tc-meta-item">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                {{ $table->capacity }} seats
                            </span>
                            @if($table->location)
                            <span class="tc-meta-item">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $table->location }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <span class="tc-status-pill
                        @if($table->status == 'available') pill-available
                        @elseif($table->status == 'occupied') pill-occupied
                        @elseif($table->status == 'reserved') pill-reserved
                        @else pill-maintenance @endif">
                        {{ ucfirst($table->status) }}
                    </span>
                </div>

                <div class="tc-qr-block">
                    <div class="tc-qr-box">
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h7v7H3V3zm2 2v3h3V5H5zm-2 9h7v7H3v-7zm2 2v3h3v-3H5zm9-11h7v7h-7V3zm2 2v3h3V5h-3zm-2 9h7v7h-7v-7zm2 2v3h3v-3h-3z"/></svg>
                    </div>
                </div>

                <div class="tc-status-switch">
                    <button onclick="changeStatus({{ $table->id }}, 'available')" class="status-btn sb-green {{ $table->status == 'available' ? 'is-on' : '' }}" title="Set available">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </button>
                    <button onclick="changeStatus({{ $table->id }}, 'occupied')" class="status-btn sb-red {{ $table->status == 'occupied' ? 'is-on' : '' }}" title="Set occupied">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <button onclick="changeStatus({{ $table->id }}, 'reserved')" class="status-btn sb-amber {{ $table->status == 'reserved' ? 'is-on' : '' }}" title="Set reserved">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </button>
                    <button onclick="changeStatus({{ $table->id }}, 'maintenance')" class="status-btn sb-gray {{ $table->status == 'maintenance' ? 'is-on' : '' }}" title="Set maintenance">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    </button>

                    <div class="tc-row-actions">
                        <a href="{{ route('tables.edit', $table) }}" class="row-action-btn" title="Edit">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <button onclick="generateQR({{ $table->id }})" class="row-action-btn qr" title="Generate QR code">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        </button>
                        <form action="{{ route('tables.destroy', $table) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="row-action-btn danger" title="Delete" onclick="return confirm('Are you sure you want to delete this table?')">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="tbl-empty">
            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            <p>No tables found</p>
            <p>Start by adding your first table</p>
            <a href="{{ route('tables.create') }}" class="btn-fill">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add first table
            </a>
        </div>
        @endforelse
    </div>

    <div class="tbl-footer">
        <div class="tbl-footer-text">Showing <span id="visibleCount">{{ $tables->count() }}</span> tables</div>
        <button onclick="refreshTables(event)" class="tbl-refresh-btn">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Refresh
        </button>
    </div>
</div>

@push('scripts')
<script>
let currentFilter = 'all';

function filterTables(status) {
    currentFilter = status;
    const cards = document.querySelectorAll('.table-card');
    let visibleCount = 0;

    cards.forEach(card => {
        if (status === 'all' || card.dataset.status === status) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    document.getElementById('visibleCount').textContent = visibleCount;

    document.querySelectorAll('.filter-chip').forEach(btn => btn.classList.remove('is-active'));
    const activeBtn = document.getElementById('filter-' + status);
    if (activeBtn) activeBtn.classList.add('is-active');
}

document.getElementById('tableSearch').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const cards = document.querySelectorAll('.table-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    document.getElementById('visibleCount').textContent = visibleCount;
});

function clearSearch() {
    document.getElementById('tableSearch').value = '';
    document.getElementById('tableSearch').dispatchEvent(new Event('keyup'));
}

function changeStatus(tableId, status) {
    if (!confirm(`Are you sure you want to mark this table as ${status}?`)) return;

    fetch(`/tables/${tableId}/status`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) location.reload();
        else alert('Failed to update table status.');
    })
    .catch(error => { console.error('Error:', error); alert('An error occurred. Please try again.'); });
}

function generateQR(tableId) {
    window.open(`/qr/${tableId}`, '_blank');
}

function generateAllQR() {
    if (!confirm('Generate QR codes for all tables?')) return;
    alert('QR codes generated for all tables!');
}

function refreshTables(e) {
    const button = e.currentTarget;
    const originalHTML = button.innerHTML;
    button.innerHTML = `
        <svg class="spin" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width:13px;height:13px;"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        Refreshing...
    `;
    button.disabled = true;
    setTimeout(() => location.reload(), 1000);
}

document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 'f') { e.preventDefault(); document.getElementById('tableSearch').focus(); }
    if (e.ctrlKey && e.key === 'r') { e.preventDefault(); refreshTables(e); }
});

setTimeout(function() { location.reload(); }, 120000);
</script>
@endpush
@endsection