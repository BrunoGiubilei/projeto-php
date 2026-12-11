import { Component, computed, inject, signal } from '@angular/core';
import { CurrencyPipe } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { TranslocoModule, TranslocoService } from '@jsverse/transloco';
import { Auth } from '../../core/auth';
import { Booking, BookingApi } from '../../core/booking';
import { Guest, GuestApi } from '../../core/guest';
import { Unit, UnitApi } from '../../core/unit';

interface CalendarCell {
  day: number | null;
  booked: boolean;
}

@Component({
  imports: [FormsModule, CurrencyPipe, TranslocoModule],
  selector: 'app-bookings',
  styleUrl: './bookings.scss',
  templateUrl: './bookings.html',
})
export class Bookings {
  private readonly bookingApi = inject(BookingApi);
  private readonly guestApi = inject(GuestApi);
  private readonly unitApi = inject(UnitApi);
  private readonly transloco = inject(TranslocoService);
  protected readonly auth = inject(Auth);

  protected readonly bookings = signal<Booking[]>([]);
  protected readonly guests = signal<Guest[]>([]);
  protected readonly units = signal<Unit[]>([]);
  protected readonly error = signal<string | null>(null);
  protected readonly selectedUnitId = signal<number | null>(null);
  protected readonly month = signal(
    new Date(new Date().getFullYear(), new Date().getMonth(), 1),
  );

  protected form = {
    unit_id: 0,
    guest_id: 0,
    check_in: '',
    check_out: '',
    adults: 1,
    children: 0,
    status: 'pending',
  };

  protected readonly monthLabel = computed(() =>
    this.month().toLocaleDateString('en-US', { month: 'long', year: 'numeric' }),
  );

  protected readonly calendar = computed<CalendarCell[]>(() => {
    const month = this.month();
    const year = month.getFullYear();
    const monthIndex = month.getMonth();
    const firstWeekday = new Date(year, monthIndex, 1).getDay();
    const daysInMonth = new Date(year, monthIndex + 1, 0).getDate();

    const bookedDays = new Set<number>();
    for (const booking of this.bookings()) {
      if (booking.status === 'cancelled') {
        continue;
      }

      const start = this.parseDate(booking.check_in);
      const end = this.parseDate(booking.check_out);

      for (let day = 1; day <= daysInMonth; day++) {
        const date = new Date(year, monthIndex, day);
        if (date >= start && date < end) {
          bookedDays.add(day);
        }
      }
    }

    const cells: CalendarCell[] = [];
    for (let i = 0; i < firstWeekday; i++) {
      cells.push({ day: null, booked: false });
    }
    for (let day = 1; day <= daysInMonth; day++) {
      cells.push({ day, booked: bookedDays.has(day) });
    }

    return cells;
  });

  constructor() {
    this.loadBookings();
    this.guestApi.list().subscribe((response) => this.guests.set(response.data));
    this.unitApi.list().subscribe((response) => this.units.set(response.data));
  }

  protected onUnitChange(unitId: number): void {
    this.form.unit_id = unitId;
    this.selectedUnitId.set(unitId || null);
    this.loadBookings();
  }

  protected create(): void {
    this.error.set(null);

    this.bookingApi.create(this.form).subscribe({
      next: () => {
        this.form.check_in = '';
        this.form.check_out = '';
        this.loadBookings();
      },
      error: (response) => {
        const errors = response.error?.errors;
        this.error.set(
          errors
            ? Object.values(errors).flat().join(' ')
            : this.transloco.translate('bookings.loadFailed'),
        );
      },
    });
  }

  protected confirm(booking: Booking): void {
    this.bookingApi
      .updateStatus(booking.id, 'confirmed')
      .subscribe(() => this.loadBookings());
  }

  protected cancel(booking: Booking): void {
    this.bookingApi
      .updateStatus(booking.id, 'cancelled')
      .subscribe(() => this.loadBookings());
  }

  protected previousMonth(): void {
    const month = this.month();
    this.month.set(new Date(month.getFullYear(), month.getMonth() - 1, 1));
  }

  protected nextMonth(): void {
    const month = this.month();
    this.month.set(new Date(month.getFullYear(), month.getMonth() + 1, 1));
  }

  private loadBookings(): void {
    this.bookingApi.list(this.selectedUnitId() ?? undefined).subscribe({
      next: (response) => this.bookings.set(response.data),
      error: () => this.error.set(this.transloco.translate('bookings.loadFailed')),
    });
  }

  private parseDate(value: string): Date {
    const [year, month, day] = value.split('-').map(Number);

    return new Date(year, month - 1, day);
  }
}
