import { Service, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { API_URL, Paginated } from './api';
import { Booking } from './booking';

export interface Payment {
  id: number;
  invoice_id: number;
  amount: string;
  method: string;
  status: string;
  reference: string | null;
  paid_at: string | null;
}

export interface Invoice {
  id: number;
  booking_id: number;
  number: string;
  issued_on: string;
  due_on: string;
  subtotal: string;
  tax: string;
  total: string;
  status: string;
  booking?: Booking;
  payments?: Payment[];
}

export interface PaymentPayload {
  amount: number;
  method: string;
  reference?: string;
}

@Service()
export class InvoiceApi {
  private readonly http = inject(HttpClient);

  list() {
    return this.http.get<Paginated<Invoice>>(`${API_URL}/invoices`);
  }

  show(id: number) {
    return this.http.get<{ data: Invoice }>(`${API_URL}/invoices/${id}`);
  }

  pay(invoiceId: number, payload: PaymentPayload) {
    return this.http.post<{ data: Payment }>(`${API_URL}/invoices/${invoiceId}/payments`, payload);
  }

  void(invoiceId: number) {
    return this.http.post<{ data: Invoice }>(`${API_URL}/invoices/${invoiceId}/void`, {});
  }
}
