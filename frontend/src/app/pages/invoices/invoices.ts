import { Component, inject, signal } from '@angular/core';
import { CurrencyPipe } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { MatSidenavModule } from '@angular/material/sidenav';
import { TranslocoModule, TranslocoService } from '@jsverse/transloco';
import { Auth } from '../../core/auth';
import { Invoice, InvoiceApi } from '../../core/invoice';

@Component({
  imports: [FormsModule, CurrencyPipe, MatSidenavModule, TranslocoModule],
  selector: 'app-invoices',
  styleUrl: './invoices.scss',
  templateUrl: './invoices.html',
})
export class Invoices {
  private readonly invoiceApi = inject(InvoiceApi);
  private readonly transloco = inject(TranslocoService);
  protected readonly auth = inject(Auth);

  protected readonly invoices = signal<Invoice[]>([]);
  protected readonly selected = signal<Invoice | null>(null);
  protected readonly error = signal<string | null>(null);
  protected payment = { amount: 0, method: 'pix', reference: '' };

  constructor() {
    this.load();
  }

  load(): void {
    this.invoiceApi.list().subscribe({
      next: (response) => this.invoices.set(response.data),
      error: () => this.error.set(this.transloco.translate('invoices.loadFailed')),
    });
  }

  open(invoice: Invoice): void {
    this.error.set(null);

    this.invoiceApi.show(invoice.id).subscribe({
      next: (response) => {
        this.selected.set(response.data);
        this.payment = { amount: 0, method: 'pix', reference: '' };
      },
      error: () => this.error.set(this.transloco.translate('invoices.detailFailed')),
    });
  }

  pay(): void {
    const invoice = this.selected();
    if (!invoice) {
      return;
    }

    this.error.set(null);

    this.invoiceApi
      .pay(invoice.id, { ...this.payment, reference: this.payment.reference || undefined })
      .subscribe({
        next: () => {
          this.open(invoice);
          this.load();
        },
        error: (response) => {
          const errors = response.error?.errors;
          this.error.set(
            errors
              ? Object.values(errors).flat().join(' ')
              : this.transloco.translate('invoices.paymentFailed'),
          );
        },
      });
  }

  voidInvoice(): void {
    const invoice = this.selected();
    if (!invoice || !window.confirm(`Void ${invoice.number}?`)) {
      return;
    }

    this.error.set(null);

    this.invoiceApi.void(invoice.id).subscribe({
      next: (response) => {
        this.selected.set(response.data);
        this.load();
      },
      error: (response) => this.error.set(response.error?.message ?? 'Unexpected error.'),
    });
  }

  close(): void {
    this.selected.set(null);
  }
}
