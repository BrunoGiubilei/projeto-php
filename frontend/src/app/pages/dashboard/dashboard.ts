import { Component, inject, signal } from '@angular/core';
import { CurrencyPipe } from '@angular/common';
import { RouterLink } from '@angular/router';
import { TranslocoModule, TranslocoService } from '@jsverse/transloco';
import { Booking, BookingApi } from '../../core/booking';
import { Property, PropertyApi } from '../../core/property';
import { FinancialReport, ReportApi } from '../../core/report';

@Component({
  imports: [CurrencyPipe, RouterLink, TranslocoModule],
  selector: 'app-dashboard',
  styleUrl: './dashboard.scss',
  templateUrl: './dashboard.html',
})
export class Dashboard {
  private readonly reportApi = inject(ReportApi);
  private readonly propertyApi = inject(PropertyApi);
  private readonly bookingApi = inject(BookingApi);
  private readonly transloco = inject(TranslocoService);

  protected readonly report = signal<FinancialReport | null>(null);
  protected readonly properties = signal<Property[]>([]);
  protected readonly bookings = signal<Booking[]>([]);
  protected readonly error = signal<string | null>(null);

  constructor() {
    this.reportApi.financial().subscribe({
      next: (response) => this.report.set(response.data),
      error: () => this.error.set(this.transloco.translate('dashboard.loadFailed')),
    });

    this.propertyApi.list().subscribe((response) => this.properties.set(response.data));

    this.bookingApi.list().subscribe((response) => this.bookings.set(response.data.slice(0, 5)));
  }
}
