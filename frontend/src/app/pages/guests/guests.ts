import { Component, inject, signal } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { TranslocoModule, TranslocoService } from '@jsverse/transloco';
import { Auth } from '../../core/auth';
import { Guest, GuestApi } from '../../core/guest';

@Component({
  imports: [FormsModule, TranslocoModule],
  selector: 'app-guests',
  styleUrl: './guests.scss',
  templateUrl: './guests.html',
})
export class Guests {
  private readonly guestApi = inject(GuestApi);
  private readonly transloco = inject(TranslocoService);
  protected readonly auth = inject(Auth);

  protected readonly guests = signal<Guest[]>([]);
  protected readonly error = signal<string | null>(null);
  protected form = { first_name: '', last_name: '', email: '', phone: '' };

  constructor() {
    this.load();
  }

  load(): void {
    this.guestApi.list().subscribe({
      next: (response) => this.guests.set(response.data),
      error: () => this.error.set(this.transloco.translate('guests.loadFailed')),
    });
  }

  create(): void {
    this.error.set(null);

    this.guestApi
      .create({ ...this.form, phone: this.form.phone || null })
      .subscribe({
        next: () => {
          this.form = { first_name: '', last_name: '', email: '', phone: '' };
          this.load();
        },
        error: (response) => {
          const errors = response.error?.errors;
          this.error.set(
            errors
              ? Object.values(errors).flat().join(' ')
              : 'Could not create the guest.',
          );
        },
      });
  }

  remove(guest: Guest): void {
    this.error.set(null);

    this.guestApi.delete(guest.id).subscribe({
      next: () => this.load(),
      error: (response) =>
        this.error.set(response.error?.message ?? 'Could not delete the guest.'),
    });
  }
}
