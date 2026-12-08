@extends('layouts.customer')

@section('title', $court->name.' — Jadwal & Booking | CourtEase')

@section('breadcrumb')
    <a href="{{ route('landing') }}" class="hover:text-white">Beranda</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
    <a href="{{ route('courts.index') }}" class="hover:text-white">Pilih Lapangan</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
    <span class="text-lime-400 font-semibold">{{ $court->name }}</span>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    {{-- Court Header Card --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5 space-y-5">
            <div class="rounded-3xl overflow-hidden bg-navy-800 border border-slate-800">
                <div class="aspect-[16/10] bg-navy-950 relative">
                    <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="w-full h-full object-cover">
                    <span class="absolute top-4 left-4 px-3 py-1 rounded-xl bg-navy-950/90 border border-slate-700 text-xs font-bold text-lime-400">
                        {{ $court->courtType->name }}
                    </span>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <h1 class="text-2xl font-extrabold text-white">{{ $court->name }}</h1>
                        <p class="text-sm text-slate-400 mt-2 leading-relaxed">{{ $court->description }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-navy-900 border border-slate-800">
                            <span class="text-slate-400 block">Permukaan</span>
                            <span class="font-bold text-white mt-0.5 block">{{ $court->surface_type ?? 'Standar Arena' }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-navy-900 border border-slate-800">
                            <span class="text-slate-400 block">Kapasitas</span>
                            <span class="font-bold text-white mt-0.5 block">{{ $court->capacity ?? 'Standar Tim' }}</span>
                        </div>
                    </div>

                    @if(!empty($court->facilities))
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Fasilitas Lapangan</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($court->facilities as $facility)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-navy-900 border border-slate-800 text-xs text-slate-200">
                                        <i data-lucide="check" class="w-3.5 h-3.5 text-lime-400"></i>
                                        {{ $facility }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Dynamic Pricing Info Card --}}
            <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-lime-400 mb-3 flex items-center gap-2">
                    <i data-lucide="tags" class="w-4 h-4"></i> Skema Tarif Dinamis
                </h2>
                <div class="space-y-2.5 text-xs">
                    @forelse($court->pricingRules as $rule)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-navy-900 border border-slate-800">
                            <div>
                                <p class="font-bold text-white">{{ $rule->name }}</p>
                                <p class="text-slate-400">{{ $rule->dayTypeLabel() }} • {{ substr($rule->start_time, 0, 5) }}–{{ substr($rule->end_time, 0, 5) }}</p>
                            </div>
                            <span class="font-extrabold text-lime-400">Rp{{ number_format($rule->price_per_hour, 0, ',', '.') }}/jam</span>
                        </div>
                    @empty
                        <div class="flex items-center justify-between p-3 rounded-xl bg-navy-900 border border-slate-800">
                            <span class="text-slate-300">Tarif Dasar Lapangan</span>
                            <span class="font-extrabold text-lime-400">Rp{{ number_format($court->base_price, 0, ',', '.') }}/jam</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Interactive Availability Calendar & Booking Form --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 sm:p-7 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-lime-400">Kalender Ketersediaan Real-Time</p>
                        <h2 class="text-xl font-extrabold text-white mt-0.5">Pilih Tanggal & Slot Waktu</h2>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="date" id="bookingDatePicker" value="{{ $selectedDate }}" min="{{ now()->toDateString() }}"
                               class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-sm font-semibold text-white focus:outline-none focus:border-lime-400">
                    </div>
                </div>

                {{-- 7-day Quick Date Ribbon --}}
                <div class="grid grid-cols-4 sm:grid-cols-7 gap-2" id="quickDateRibbon">
                    @for($i = 0; $i < 7; $i++)
                        @php $d = now()->addDays($i); $dStr = $d->toDateString(); @endphp
                        <button type="button" data-date="{{ $dStr }}"
                                onclick="loadSchedule('{{ $dStr }}')"
                                class="date-pill p-2.5 rounded-2xl border text-center transition {{ $selectedDate === $dStr ? 'bg-lime-400 text-navy-950 border-lime-400 font-extrabold' : 'bg-navy-900 border-slate-800 text-slate-300 hover:border-lime-400/50' }}">
                            <span class="block text-[10px] uppercase opacity-80">{{ $d->translatedFormat('D') }}</span>
                            <span class="block text-base font-extrabold leading-tight">{{ $d->format('d') }}</span>
                            <span class="block text-[10px] opacity-75">{{ $d->translatedFormat('M') }}</span>
                        </button>
                    @endfor
                </div>

                {{-- Legend --}}
                <div class="flex flex-wrap items-center gap-4 text-xs pt-1 border-t border-slate-800/80">
                    <span class="inline-flex items-center gap-1.5 text-slate-300">
                        <span class="w-3 h-3 rounded bg-navy-900 border border-slate-600"></span> Tersedia
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-lime-400 font-semibold">
                        <span class="w-3 h-3 rounded bg-lime-400"></span> Dipilih
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-rose-400">
                        <span class="w-3 h-3 rounded bg-rose-500/30 border border-rose-500/50"></span> Terpesan
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-amber-400">
                        <span class="w-3 h-3 rounded bg-amber-500/30 border border-amber-500/50"></span> Pemeliharaan
                    </span>
                </div>

                {{-- Slots Grid --}}
                <div id="scheduleStatusBanner" class="hidden rounded-2xl p-4 bg-amber-500/10 border border-amber-500/30 text-amber-300 text-sm"></div>

                <div id="slotsLoading" class="hidden py-10 text-center text-sm text-slate-400">
                    Memuat ketersediaan jadwal...
                </div>

                <div id="slotsContainer" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5">
                    @foreach($schedule['slots'] as $idx => $slot)
                        @php
                            $baseClass = match($slot['status']) {
                                'available' => 'slot-btn bg-navy-900 border-slate-700 hover:border-lime-400 text-white cursor-pointer',
                                'booked' => 'bg-rose-500/10 border-rose-500/30 text-rose-300/70 cursor-not-allowed',
                                'maintenance' => 'bg-amber-500/10 border-amber-500/30 text-amber-300/80 cursor-not-allowed',
                                default => 'bg-slate-900/60 border-slate-800 text-slate-500 cursor-not-allowed',
                            };
                        @endphp
                        <button type="button"
                                data-index="{{ $idx }}"
                                data-start="{{ $slot['start'] }}"
                                data-end="{{ $slot['end'] }}"
                                data-status="{{ $slot['status'] }}"
                                data-price="{{ $slot['price_per_hour'] }}"
                                data-rule="{{ $slot['rule_name'] }}"
                                @if($slot['status'] !== 'available') disabled @endif
                                onclick="handleSlotClick({{ $idx }})"
                                class="rounded-2xl border p-3 text-left transition {{ $baseClass }}">
                            <div class="flex items-center justify-between gap-1">
                                <span class="text-xs font-extrabold">{{ $slot['start'] }}–{{ $slot['end'] }}</span>
                            </div>
                            <p class="text-[11px] mt-1 font-semibold {{ $slot['status'] === 'available' ? 'text-lime-400' : '' }}">
                                @if($slot['status'] === 'available')
                                    Rp{{ number_format($slot['price_per_hour'], 0, ',', '.') }}
                                @else
                                    {{ $slot['status_label'] }}
                                @endif
                            </p>
                        </button>
                    @endforeach
                </div>

                {{-- Booking Summary & Submit Form --}}
                <form action="{{ route('customer.bookings.store') }}" method="POST" id="bookingForm" class="rounded-2xl bg-navy-900 border border-slate-800 p-5 space-y-4">
                    @csrf
                    <input type="hidden" name="court_id" value="{{ $court->id }}">
                    <input type="hidden" name="booking_date" id="formBookingDate" value="{{ $selectedDate }}">
                    <input type="hidden" name="start_time" id="formStartTime" value="{{ old('start_time') }}">
                    <input type="hidden" name="end_time" id="formEndTime" value="{{ old('end_time') }}">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-800">
                        <div>
                            <h3 class="text-sm font-extrabold text-white">Ringkasan Pilihan Jadwal</h3>
                            <p class="text-xs text-slate-400" id="selectionHint">Klik 1 slot (1 jam) atau klik slot awal dan slot akhir berurutan.</p>
                        </div>
                        <button type="button" onclick="resetSelection()" class="text-xs font-bold text-slate-400 hover:text-white self-start sm:self-auto">
                            Reset Pilihan
                        </button>
                    </div>

                    <div id="breakdownBox" class="hidden space-y-3">
                        <div class="grid grid-cols-3 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-navy-800 border border-slate-700/70">
                                <span class="text-slate-400 block">Tanggal</span>
                                <span class="font-bold text-white" id="summaryDate">-</span>
                            </div>
                            <div class="p-3 rounded-xl bg-navy-800 border border-slate-700/70">
                                <span class="text-slate-400 block">Jam Main</span>
                                <span class="font-bold text-lime-400" id="summaryTime">-</span>
                            </div>
                            <div class="p-3 rounded-xl bg-navy-800 border border-slate-700/70">
                                <span class="text-slate-400 block">Durasi</span>
                                <span class="font-bold text-white" id="summaryDuration">-</span>
                            </div>
                        </div>

                        <div id="hourlyLines" class="space-y-1.5 text-xs bg-navy-850 rounded-xl p-3 border border-slate-800"></div>

                        <div class="flex items-center justify-between pt-2">
                            <span class="text-sm font-bold text-slate-300">Estimasi Total Tagihan</span>
                            <span class="text-2xl font-extrabold text-lime-400" id="summaryTotal">Rp0</span>
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Catatan Tim / Permintaan Khusus (Opsional)</label>
                        <input type="text" name="notes" id="notes" value="{{ old('notes') }}"
                               placeholder="Contoh: Sparring tim futsal kampus, butuh rompi tambahan"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-800 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-lime-400">
                    </div>

                    @if($errors->any())
                        <div class="p-3.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-xs text-rose-300 space-y-1">
                            @foreach($errors->all() as $err)
                                <p>• {{ $err }}</p>
                            @endforeach
                        </div>
                    @endif

                    @auth
                        @if(auth()->user()->isCustomer())
                            <button type="submit" id="submitBookingBtn" disabled
                                    class="w-full py-3.5 rounded-xl bg-lime-400 disabled:bg-slate-700 disabled:text-slate-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition flex items-center justify-center gap-2">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                Konfirmasi & Buat Booking
                            </button>
                        @else
                            <div class="p-3 rounded-xl bg-sky-500/10 border border-sky-500/30 text-xs text-sky-300 text-center">
                                Anda masuk sebagai Admin. Silakan gunakan akun Pelanggan untuk membuat booking.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="w-full py-3.5 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition flex items-center justify-center gap-2">
                            <i data-lucide="log-in" class="w-4 h-4"></i>
                            Masuk sebagai Pelanggan untuk Booking
                        </a>
                    @endauth
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentSlots = @json($schedule['slots']);
    let currentDate = @json($selectedDate);
    let selectedStartIdx = null;
    let selectedEndIdx = null;
    const maxHours = {{ (int) config('courtease.max_booking_hours', 6) }};
    const scheduleEndpoint = @json(route('courts.schedule.json', $court));

    const datePicker = document.getElementById('bookingDatePicker');
    datePicker.addEventListener('change', (e) => {
        if (e.target.value) {
            loadSchedule(e.target.value);
        }
    });

    async function loadSchedule(date) {
        currentDate = date;
        document.getElementById('bookingDatePicker').value = date;
        document.getElementById('formBookingDate').value = date;
        resetSelection();

        document.querySelectorAll('.date-pill').forEach(btn => {
            const active = btn.dataset.date === date;
            btn.className = active
                ? 'date-pill p-2.5 rounded-2xl border text-center transition bg-lime-400 text-navy-950 border-lime-400 font-extrabold'
                : 'date-pill p-2.5 rounded-2xl border text-center transition bg-navy-900 border-slate-800 text-slate-300 hover:border-lime-400/50';
        });

        const loading = document.getElementById('slotsLoading');
        const container = document.getElementById('slotsContainer');
        const banner = document.getElementById('scheduleStatusBanner');

        loading.classList.remove('hidden');
        container.classList.add('hidden');
        banner.classList.add('hidden');

        try {
            const res = await fetch(`${scheduleEndpoint}?date=${encodeURIComponent(date)}`);
            const data = await res.json();
            currentSlots = data.slots || [];

            if (!data.is_open) {
                banner.textContent = data.reason || 'Lapangan tidak tersedia pada tanggal ini.';
                banner.classList.remove('hidden');
                container.innerHTML = '';
            } else {
                renderSlots();
            }
        } catch (err) {
            banner.textContent = 'Gagal memuat jadwal. Silakan muat ulang halaman.';
            banner.classList.remove('hidden');
        } finally {
            loading.classList.add('hidden');
            container.classList.remove('hidden');
        }
    }

    function formatRupiah(amount) {
        return 'Rp' + Number(amount).toLocaleString('id-ID');
    }

    function renderSlots() {
        const container = document.getElementById('slotsContainer');
        container.innerHTML = currentSlots.map((slot, idx) => {
            const isSelected = selectedStartIdx !== null && idx >= selectedStartIdx && idx <= selectedEndIdx;
            let cls = '';
            if (isSelected) {
                cls = 'bg-lime-400 border-lime-400 text-navy-950 cursor-pointer ring-2 ring-lime-400/40';
            } else if (slot.status === 'available') {
                cls = 'bg-navy-900 border-slate-700 hover:border-lime-400 text-white cursor-pointer';
            } else if (slot.status === 'booked') {
                cls = 'bg-rose-500/10 border-rose-500/30 text-rose-300/70 cursor-not-allowed';
            } else if (slot.status === 'maintenance') {
                cls = 'bg-amber-500/10 border-amber-500/30 text-amber-300/80 cursor-not-allowed';
            } else {
                cls = 'bg-slate-900/60 border-slate-800 text-slate-500 cursor-not-allowed';
            }

            const disabledAttr = slot.status !== 'available' ? 'disabled' : '';
            const priceOrStatus = slot.status === 'available'
                ? `<span class="${isSelected ? 'text-navy-950 font-extrabold' : 'text-lime-400 font-semibold'}">${formatRupiah(slot.price_per_hour)}</span>`
                : `<span>${slot.status_label}</span>`;

            return `
                <button type="button" ${disabledAttr} onclick="handleSlotClick(${idx})"
                        class="rounded-2xl border p-3 text-left transition ${cls}">
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-xs font-extrabold">${slot.start}–${slot.end}</span>
                    </div>
                    <p class="text-[11px] mt-1">${priceOrStatus}</p>
                </button>
            `;
        }).join('');
    }

    function handleSlotClick(idx) {
        if (currentSlots[idx]?.status !== 'available') return;

        if (selectedStartIdx === null || (selectedStartIdx !== selectedEndIdx) || idx < selectedStartIdx) {
            selectedStartIdx = idx;
            selectedEndIdx = idx;
        } else if (idx === selectedStartIdx) {
            resetSelection();
            return;
        } else {
            // Pastikan seluruh slot antara start dan end berstatus available
            for (let i = selectedStartIdx; i <= idx; i++) {
                if (currentSlots[i].status !== 'available') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Rentang Tidak Valid',
                        text: 'Anda tidak dapat memilih rentang yang melewati jadwal terpesan atau pemeliharaan.',
                        background: '#0F192E',
                        color: '#F8FAFC',
                        confirmButtonColor: '#A3E635',
                    });
                    return;
                }
            }

            const duration = (idx - selectedStartIdx) + 1;
            if (duration > maxHours) {
                Swal.fire({
                    icon: 'info',
                    title: 'Batas Durasi',
                    text: `Maksimal pemesanan adalah ${maxHours} jam per transaksi.`,
                    background: '#0F192E',
                    color: '#F8FAFC',
                    confirmButtonColor: '#A3E635',
                });
                return;
            }
            selectedEndIdx = idx;
        }

        renderSlots();
        updateSummary();
    }

    function resetSelection() {
        selectedStartIdx = null;
        selectedEndIdx = null;
        document.getElementById('formStartTime').value = '';
        document.getElementById('formEndTime').value = '';
        document.getElementById('breakdownBox').classList.add('hidden');
        const btn = document.getElementById('submitBookingBtn');
        if (btn) btn.disabled = true;
        renderSlots();
    }

    function updateSummary() {
        if (selectedStartIdx === null || selectedEndIdx === null) return;

        const startSlot = currentSlots[selectedStartIdx];
        const endSlot = currentSlots[selectedEndIdx];
        const chosen = currentSlots.slice(selectedStartIdx, selectedEndIdx + 1);
        const total = chosen.reduce((acc, s) => acc + Number(s.price_per_hour), 0);

        document.getElementById('formStartTime').value = startSlot.start;
        document.getElementById('formEndTime').value = endSlot.end;
        document.getElementById('summaryDate').textContent = currentDate;
        document.getElementById('summaryTime').textContent = `${startSlot.start} – ${endSlot.end} WIB`;
        document.getElementById('summaryDuration').textContent = `${chosen.length} Jam`;
        document.getElementById('summaryTotal').textContent = formatRupiah(total);

        document.getElementById('hourlyLines').innerHTML = chosen.map(s => `
            <div class="flex items-center justify-between text-slate-300">
                <span>${s.start}–${s.end} <span class="text-slate-500">(${s.rule_name})</span></span>
                <span class="font-bold text-white">${formatRupiah(s.price_per_hour)}</span>
            </div>
        `).join('');

        document.getElementById('breakdownBox').classList.remove('hidden');
        const btn = document.getElementById('submitBookingBtn');
        if (btn) btn.disabled = false;
    }
</script>
@endpush
@endsection
