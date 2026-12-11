import { Component, inject, signal } from '@angular/core';
import { CurrencyPipe } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { Invoice, InvoiceApi } from '../../core/invoice';

@Component({
  imports: [FormsModule, CurrencyPipe],
  selector: 'app-invoices',
  styleUrl: './invoices.scss',
  templateUrl: './invoices.html',
})
export class Invoices {
  private readonly invoiceApi = inject(InvoiceApi);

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
      error: () => this.error.set('Could not load invoices.'),
    });
  }

  open(invoice: Invoice): void {
    this.error.set(null);

    this.invoiceApi.show(invoice.id).subscribe({
      next: (response) => {
        this.selected.set(response.data);
        this.payment = { amount: 0, method: 'pix', reference: '' };
      },
      error: () => this.error.set('Could not load the invoice.'),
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
              : 'Could not register the payment.',
          );
        },
      });
  }

  close(): void {
    this.selected.set(null);
  }
}
