<aside style="width:260px; background:#1f2937; color:#fff; padding:20px 16px;">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:18px;">
        <div style="width:40px; height:40px; background:linear-gradient(135deg,#667eea,#764ba2); border-radius:8px; display:flex; align-items:center; justify-content:center; font-weight:700;">E</div>
        <div>
            <div style="font-weight:700;">{{ config('app.name') }}</div>
            <div style="font-size:0.85rem; opacity:0.8;">Admin Panel</div>
        </div>
    </div>

    <nav style="margin-top:8px;">
        <a href="{{ route('admin.dashboard') }}" style="display:block; padding:10px 12px; color:#fff; border-radius:6px; margin-bottom:6px; text-decoration:none; background:{{ request()->routeIs('admin.dashboard') ? 'linear-gradient(90deg,#334155,#4f46e5)' : 'transparent' }};">🏠 Dashboard</a>
        <a href="{{ route('admin.products') }}" style="display:block; padding:10px 12px; color:#fff; border-radius:6px; margin-bottom:6px; text-decoration:none; background:{{ request()->routeIs('admin.products*') ? 'linear-gradient(90deg,#334155,#4f46e5)' : 'transparent' }};">🛍️ Produk</a>
        <a href="{{ route('admin.orders') }}" style="display:block; padding:10px 12px; color:#fff; border-radius:6px; margin-bottom:6px; text-decoration:none; background:{{ request()->routeIs('admin.orders*') ? 'linear-gradient(90deg,#334155,#4f46e5)' : 'transparent' }};">📦 Pesanan</a>
        <div style="height:1px; background:rgba(255,255,255,0.06); margin:12px 0;"></div>
        <a href="/" style="display:block; padding:10px 12px; color:#fff; border-radius:6px; margin-bottom:6px; text-decoration:none;">🔙 Kembali ke Toko</a>
    </nav>

    <div style="position:absolute; bottom:16px; left:16px; display:flex; align-items:center; gap:8px;">
        <div style="font-size:0.7rem; opacity:0.6;">{{ Auth::user()->name }}</div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" style="padding:4px 8px; background:rgba(255,255,255,0.1); color:#fff; border:1px solid rgba(255,255,255,0.15); border-radius:3px; font-weight:500; cursor:pointer; transition:all 0.2s ease; font-size:0.75rem; white-space:nowrap;">
                Logout
            </button>
        </form>
    </div>
</aside>
