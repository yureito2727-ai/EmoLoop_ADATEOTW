@extends('layouts.app')

@section('title', 'Chọn nhân vật – Emo Loop')
@section('body_class', 'page-game')

@section('content')
<link rel="stylesheet" href="{{ asset('css/chon-nhan-vat.css') }}">
<div class="cn-wrap">
    <div class="cn-head">
        <a class="cn-back" href="{{ url('/') }}" aria-label="Quay lại màn hình chính">
            <svg viewBox="0 0 24 24"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="cn-title">Emo Loop</h1>
        <span></span>
    </div>

    <section class="cn-card" aria-label="Chọn nhân vật">
        <div class="tc-bar">
            <h2>Chọn nhân vật</h2>
            <label class="tc-search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input type="search" id="tcQ" placeholder="Tìm theo tên nhân vật" autocomplete="off" aria-label="Tìm nhân vật theo tên">
            </label>
        </div>

        <div class="tc-grid" id="tcGrid">
            @forelse ($nhanVats as $nv)
                @php $tt = ($trangThai ?? [])[$nv->id] ?? null; @endphp
                <a class="tc-card" href="{{ route('game.chuong-ds', $nv) }}"
                   data-ten="{{ $nv->ten }}" aria-label="Chọn {{ $nv->ten }}">
                    @if ($nv->anh)
                        <img class="tc-img" src="{{ asset('storage/'.$nv->anh) }}" alt="{{ $nv->ten }}" loading="lazy">
                    @else
                        <div class="tc-ph">Ảnh nhân vật</div>
                    @endif

                    @if ($tt)
                        <span class="tc-badge {{ $tt['loai'] === 'da_chinh_phuc' ? 'is-done' : '' }}">
                            @if ($tt['loai'] === 'da_chinh_phuc')
                                Đã chinh phục
                            @else
                                Đang chơi{{ !empty($tt['chuong']) ? ' · Chương '.$tt['chuong'] : '' }}
                            @endif
                        </span>
                    @else
                        <span class="tc-badge is-new">Mới</span>
                    @endif

                    <div class="tc-label">
                        <b>{{ $nv->ten }}</b>
                        @if ($nv->mo_ta)<span>{{ $nv->mo_ta }}</span>@endif
                    </div>
                </a>
            @empty
                <p class="tc-none">Chưa có nhân vật nào.</p>
            @endforelse
        </div>

        <p class="tc-none" id="tcNone" hidden>Không tìm thấy nhân vật nào khớp với tên bạn gõ.</p>
    </section>
</div>

<script>
(function () {
    var grid = document.getElementById('tcGrid');
    var none = document.getElementById('tcNone');
    var q = document.getElementById('tcQ');
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.tc-card'));
    var coHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    var giamChuyenDong = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Tìm theo tên (bỏ dấu tiếng Việt) */
    function boDau(s) {
        return s.normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd').replace(/Đ/g, 'D').toLowerCase().trim();
    }
    q.addEventListener('input', function () {
        var k = boDau(q.value), thay = 0;
        cards.forEach(function (c) {
            var ok = !k || boDau(c.dataset.ten).indexOf(k) !== -1;
            c.hidden = !ok;
            if (ok) thay++;
        });
        none.hidden = thay > 0 || !cards.length;
    });

    /* Thẻ nghiêng nhẹ theo chuột */
    if (coHover && !giamChuyenDong) {
        cards.forEach(function (card) {
            card.addEventListener('mousemove', function (ev) {
                var r = card.getBoundingClientRect();
                var x = (ev.clientX - r.left) / r.width - 0.5;
                var y = (ev.clientY - r.top) / r.height - 0.5;
                card.style.setProperty('--ry', (x * 8).toFixed(2) + 'deg');
                card.style.setProperty('--rx', (-y * 8).toFixed(2) + 'deg');
            });
            card.addEventListener('mouseleave', function () {
                card.style.removeProperty('--rx');
                card.style.removeProperty('--ry');
            });
        });
    }
})();
</script>
@endsection