import { Component, inject, signal } from '@angular/core';
import { CurrencyPipe } from '@angular/common';
import { FinancialReport, ReportApi } from '../../core/report';

@Component({
  imports: [CurrencyPipe],
  selector: 'app-dashboard',
  styleUrl: './dashboard.scss',
  templateUrl: './dashboard.html',
})
export class Dashboard {
  private readonly reportApi = inject(ReportApi);

  protected readonly report = signal<FinancialReport | null>(null);
  protected readonly error = signal<string | null>(null);

  constructor() {
    this.reportApi.financial().subscribe({
      next: (response) => this.report.set(response.data),
      error: () => this.error.set('Could not load the report.'),
    });
  }
}
