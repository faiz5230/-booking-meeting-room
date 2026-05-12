<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Info Box --}}
        <div style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 16px;">
            <div style="display: flex; align-items: flex-start; gap: 12px;">
                <x-filament::icon
                    icon="heroicon-o-information-circle"
                    style="width: 20px; height: 20px; color: #2563eb; flex-shrink: 0; margin-top: 2px;"
                />
                <div style="flex: 1; font-size: 14px; color: #1e3a8a;">
                    <p style="font-weight: 600; margin-bottom: 4px;">Tips Menggunakan Kalender</p>
                    <ul style="list-style: disc; list-style-position: inside; color: #1e40af;">
                        <li>Booking dengan border tebal & ⭐ adalah booking Anda</li>
                        <li>Klik menu <strong>"Semua Booking" → "+ New Booking"</strong> untuk membuat booking</li>
                        <li>Anda bisa edit/cancel booking sendiri dari menu "Semua Booking"</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Legend Warna --}}
        <div style="background-color: white; border-radius: 12px; padding: 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
            <h3 style="font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 12px;">
                Keterangan Warna:
            </h3>
            <div style="display: flex; flex-wrap: wrap; gap: 12px; font-size: 12px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-block; width: 16px; height: 12px; border-radius: 4px; background-color: #3b82f6; box-shadow: 0 0 0 2px #1d4ed8;"></span>
                    <span style="color: #4b5563;">⭐ Booking Saya</span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-block; width: 12px; height: 12px; border-radius: 4px; background-color: #f59e0b;"></span>
                    <span style="color: #4b5563;">Pending</span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-block; width: 12px; height: 12px; border-radius: 4px; background-color: #10b981;"></span>
                    <span style="color: #4b5563;">Disetujui</span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-block; width: 12px; height: 12px; border-radius: 4px; background-color: #8b5cf6;"></span>
                    <span style="color: #4b5563;">Sedang Digunakan</span>
                </div>
            </div>
        </div>

        {{-- Widget Kalender --}}
        <div>
            @foreach ($this->getHeaderWidgets() as $widget)
                @livewire($widget)
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
