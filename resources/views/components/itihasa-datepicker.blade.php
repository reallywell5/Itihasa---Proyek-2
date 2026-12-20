@props([
    'name',
    'id' => null,
    'value' => '',
    'min' => null,
    'max' => null,
    'required' => false,
    'placeholder' => 'Pilih tanggal...',
    'theme' => 'user',
    'align' => 'left',
    'compact' => false,
])

@php
    $inputId = $id ?: ('itihasa-date-' . \Illuminate\Support\Str::slug($name) . '-' . \Illuminate\Support\Str::random(5));

    $palette = match ($theme) {
        'admin' => [
            'trigger' => 'bg-white border-slate-200 text-slate-800 hover:border-[#1e3a8a]/50 focus:border-[#1e3a8a] focus:ring-2 focus:ring-[#1e3a8a]/20',
            'icon' => 'text-[#1e3a8a]',
            'popupBorder' => 'border-slate-200',
            'headerBg' => 'bg-[#1e3a8a] text-white',
            'headerSub' => 'text-blue-200',
            'headerBtn' => 'text-white/80 hover:text-white hover:bg-white/15',
            'monthTitle' => 'font-bold text-white',
            'selected' => 'bg-[#1e3a8a] text-white font-bold shadow-xs',
            'today' => 'ring-1 ring-[#1e3a8a] text-[#1e3a8a] font-bold bg-blue-50/70',
            'dayHover' => 'hover:bg-blue-50 hover:text-[#1e3a8a]',
            'todayBtn' => 'text-[#1e3a8a] hover:bg-blue-50',
            'footerBg' => 'bg-slate-50 border-slate-100',
        ],
        'petugas' => [
            'trigger' => 'bg-white border-slate-200 text-slate-800 hover:border-emerald-500 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20',
            'icon' => 'text-emerald-600',
            'popupBorder' => 'border-slate-200',
            'headerBg' => 'bg-emerald-700 text-white',
            'headerSub' => 'text-emerald-200',
            'headerBtn' => 'text-white/80 hover:text-white hover:bg-white/15',
            'monthTitle' => 'font-bold text-white',
            'selected' => 'bg-emerald-600 text-white font-bold shadow-xs',
            'today' => 'ring-1 ring-emerald-600 text-emerald-700 font-bold bg-emerald-50/70',
            'dayHover' => 'hover:bg-emerald-50 hover:text-emerald-700',
            'todayBtn' => 'text-emerald-700 hover:bg-emerald-50',
            'footerBg' => 'bg-slate-50 border-slate-100',
        ],
        default => [
            'trigger' => 'bg-[#F8F7F4] border-neutral-200 text-[#1A1A1A] hover:border-[#8C3B2B]/60 focus:bg-white focus:border-[#8C3B2B]',
            'icon' => 'text-[#8C3B2B]',
            'popupBorder' => 'border-neutral-200',
            'headerBg' => 'bg-[#1A1A1A] text-white',
            'headerSub' => 'text-[#C59B27]',
            'headerBtn' => 'text-white/80 hover:text-white hover:bg-white/10',
            'monthTitle' => 'font-serif font-medium text-white',
            'selected' => 'bg-[#8C3B2B] text-white font-semibold shadow-xs',
            'today' => 'ring-1 ring-[#B8860B] text-[#8C3B2B] font-semibold bg-[#F8F7F4]',
            'dayHover' => 'hover:bg-[#F8F7F4] hover:text-[#8C3B2B]',
            'todayBtn' => 'text-[#8C3B2B] hover:bg-[#F8F7F4]',
            'footerBg' => 'bg-[#F8F7F4] border-neutral-200',
        ],
    };

    $sizeClasses = $compact
        ? 'px-3 py-1.5 text-xs rounded-lg gap-2'
        : 'w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg gap-2.5';
@endphp

<div class="relative {{ $compact ? 'inline-block' : 'w-full' }}"
     data-itihasa-datepicker
     x-data="{
        open: false,
        value: @js((string) $value),
        min: @js($min ? (string) $min : ''),
        max: @js($max ? (string) $max : ''),
        compact: @js((bool) $compact),
        placeholder: @js($placeholder),
        viewYear: 2026,
        viewMonth: 0,
        monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
        monthShort: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        dayNames: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
        dayHeaders: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],

        init() {
            const ref = this.parseIso(this.value) || this.parseIso(this.min) || new Date();
            this.viewYear = ref.getFullYear();
            this.viewMonth = ref.getMonth();
        },
        parseIso(str) {
            if (!str || !/^\d{4}-\d{2}-\d{2}$/.test(str)) return null;
            const [y, m, d] = str.split('-').map(Number);
            return new Date(y, m - 1, d);
        },
        toIso(y, m, d) {
            return String(y) + '-' + String(m + 1).padStart(2, '0') + '-' + String(d).padStart(2, '0');
        },
        todayIso() {
            const t = new Date();
            return this.toIso(t.getFullYear(), t.getMonth(), t.getDate());
        },
        isDisabled(iso) {
            if (this.min && iso < this.min) return true;
            if (this.max && iso > this.max) return true;
            return false;
        },
        get formattedLabel() {
            const dt = this.parseIso(this.value);
            if (!dt) return this.placeholder;
            if (this.compact) {
                return dt.getDate() + ' ' + this.monthShort[dt.getMonth()] + ' ' + dt.getFullYear();
            }
            return this.dayNames[dt.getDay()] + ', ' + dt.getDate() + ' ' + this.monthNames[dt.getMonth()] + ' ' + dt.getFullYear();
        },
        get yearsRange() {
            const current = new Date().getFullYear();
            const start = Math.min(current - 5, this.viewYear - 2);
            const end = Math.max(current + 5, this.viewYear + 2);
            const list = [];
            for (let y = start; y <= end; y++) list.push(y);
            return list;
        },
        get calendarCells() {
            const first = new Date(this.viewYear, this.viewMonth, 1);
            const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
            // Monday-first offset: Mon=0 .. Sun=6
            const startOffset = (first.getDay() + 6) % 7;
            const cells = [];

            const prevDays = new Date(this.viewYear, this.viewMonth, 0).getDate();
            for (let i = startOffset - 1; i >= 0; i--) {
                const day = prevDays - i;
                const d = new Date(this.viewYear, this.viewMonth - 1, day);
                const iso = this.toIso(d.getFullYear(), d.getMonth(), d.getDate());
                cells.push({ day, iso, inMonth: false, isSunday: d.getDay() === 0, disabled: this.isDisabled(iso) });
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const d = new Date(this.viewYear, this.viewMonth, day);
                const iso = this.toIso(this.viewYear, this.viewMonth, day);
                cells.push({ day, iso, inMonth: true, isSunday: d.getDay() === 0, disabled: this.isDisabled(iso) });
            }

            const remainder = cells.length % 7;
            if (remainder > 0) {
                const trailing = 7 - remainder;
                for (let day = 1; day <= trailing; day++) {
                    const d = new Date(this.viewYear, this.viewMonth + 1, day);
                    const iso = this.toIso(d.getFullYear(), d.getMonth(), d.getDate());
                    cells.push({ day, iso, inMonth: false, isSunday: d.getDay() === 0, disabled: this.isDisabled(iso) });
                }
            }

            return cells;
        },
        prevMonth() {
            if (this.viewMonth === 0) {
                this.viewMonth = 11;
                this.viewYear--;
            } else {
                this.viewMonth--;
            }
        },
        nextMonth() {
            if (this.viewMonth === 11) {
                this.viewMonth = 0;
                this.viewYear++;
            } else {
                this.viewMonth++;
            }
        },
        selectDate(iso) {
            if (this.isDisabled(iso)) return;
            this.value = iso;
            const dt = this.parseIso(iso);
            if (dt) {
                this.viewYear = dt.getFullYear();
                this.viewMonth = dt.getMonth();
            }
            this.open = false;
            this.$nextTick(() => {
                if (this.$refs.dateInput) {
                    this.$refs.dateInput.value = iso;
                    this.$refs.dateInput.dispatchEvent(new Event('input', { bubbles: true }));
                    this.$refs.dateInput.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        },
        selectToday() {
            const iso = this.todayIso();
            if (!this.isDisabled(iso)) {
                this.selectDate(iso);
            }
        }
     }"
     @click.outside="open = false"
     @keydown.escape.window="open = false">

    {{-- HIDDEN/SR-ONLY REAL FORM INPUT (KEEPS NATIVE FORM SUBMISSION + JS LISTENERS) --}}
    <input type="text"
           name="{{ $name }}"
           id="{{ $inputId }}"
           x-ref="dateInput"
           value="{{ $value }}"
           :value="value"
           @if($required) required @endif
           tabindex="-1"
           autocomplete="off"
           aria-hidden="true"
           class="sr-only pointer-events-none">

    {{-- TRIGGER BUTTON --}}
    <button type="button"
            @click="open = !open"
            class="inline-flex items-center justify-between border transition focus:outline-none cursor-pointer {{ $sizeClasses }} {{ $palette['trigger'] }}">
        <span class="inline-flex items-center gap-2 min-w-0 truncate">
            <svg class="w-4 h-4 shrink-0 {{ $palette['icon'] }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
            </svg>
            <span class="truncate font-medium"
                  :class="value ? '' : 'opacity-60'"
                  x-text="formattedLabel"></span>
        </span>
        <svg class="w-3.5 h-3.5 opacity-55 shrink-0 transition-transform duration-200"
             :class="open ? 'rotate-180' : ''"
             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    {{-- KALENDER ITIHASA POPOVER --}}
    <div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 translate-y-1 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-1 scale-95"
         class="absolute {{ $align === 'right' ? 'right-0' : 'left-0' }} mt-2 w-[300px] sm:w-[316px] rounded-xl bg-white border {{ $palette['popupBorder'] }} shadow-2xl overflow-hidden z-50">

        {{-- BRANDED ITIHASA HEADER --}}
        <div class="px-4 py-3 {{ $palette['headerBg'] }}">
            <div class="flex items-center justify-between gap-2">
                <button type="button"
                        @click="prevMonth()"
                        aria-label="Bulan sebelumnya"
                        class="w-7 h-7 rounded-md flex items-center justify-center transition cursor-pointer {{ $palette['headerBtn'] }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <span class="text-sm tracking-wide {{ $palette['monthTitle'] }}"
                      x-text="monthNames[viewMonth] + ' ' + viewYear"></span>

                <button type="button"
                        @click="nextMonth()"
                        aria-label="Bulan berikutnya"
                        class="w-7 h-7 rounded-md flex items-center justify-center transition cursor-pointer {{ $palette['headerBtn'] }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- WEEKDAYS & DAY GRID --}}
        <div class="p-3 bg-white">
            <div class="grid grid-cols-7 gap-1 mb-1.5 text-center">
                <template x-for="(dh, idx) in dayHeaders" :key="idx">
                    <span class="text-[10px] font-bold uppercase tracking-wider py-1"
                          :class="idx === 6 ? 'text-[#8C3B2B]' : 'text-neutral-400'"
                          x-text="dh"></span>
                </template>
            </div>

            <div class="grid grid-cols-7 gap-1">
                <template x-for="cell in calendarCells" :key="cell.iso">
                    <button type="button"
                            @click="selectDate(cell.iso)"
                            :disabled="cell.disabled"
                            class="h-8 w-full rounded-lg text-xs flex items-center justify-center transition relative"
                            :class="{
                                '{{ $palette['selected'] }}': value === cell.iso,
                                '{{ $palette['today'] }}': value !== cell.iso && cell.iso === todayIso() && !cell.disabled,
                                'text-neutral-300 cursor-not-allowed line-through': cell.disabled,
                                'text-neutral-300 hover:bg-neutral-50': !cell.inMonth && !cell.disabled && value !== cell.iso,
                                'text-[#8C3B2B] {{ $palette['dayHover'] }} cursor-pointer': cell.inMonth && cell.isSunday && !cell.disabled && value !== cell.iso && cell.iso !== todayIso(),
                                'text-slate-700 {{ $palette['dayHover'] }} cursor-pointer': cell.inMonth && !cell.isSunday && !cell.disabled && value !== cell.iso && cell.iso !== todayIso()
                            }">
                        <span x-text="cell.day"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- FOOTER BAR --}}
        <div class="px-3.5 py-2.5 border-t flex items-center justify-between text-[11px] {{ $palette['footerBg'] }}">
            <button type="button"
                    @click="selectToday()"
                    :disabled="isDisabled(todayIso())"
                    class="px-2.5 py-1 rounded-md font-semibold transition cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed {{ $palette['todayBtn'] }}">
                Hari Ini
            </button>

            <button type="button"
                    @click="open = false"
                    class="px-2.5 py-1 rounded-md text-neutral-500 hover:text-neutral-800 font-medium transition cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>
