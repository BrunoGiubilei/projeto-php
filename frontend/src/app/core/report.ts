import { Service, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { API_URL } from './api';

export interface FinancialReport {
  invoiced_total: number;
  received_total: number;
  outstanding_total: number;
  invoices_by_status: { status: string; count: number; total: string }[];
  bookings_by_status: { status: string; count: number }[];
}

@Service()
export class ReportApi {
  private readonly http = inject(HttpClient);

  financial() {
    return this.http.get<{ data: FinancialReport }>(`${API_URL}/reports/financial`);
  }
}
