import { Component, inject, signal } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { TranslocoModule, TranslocoService } from '@jsverse/transloco';
import { Auth } from '../../core/auth';
import { Booking, BookingApi } from '../../core/booking';
import { Message, MessageApi } from '../../core/message';

@Component({
  imports: [FormsModule, TranslocoModule],
  selector: 'app-messages',
  styleUrl: './messages.scss',
  templateUrl: './messages.html',
})
export class Messages {
  private readonly messageApi = inject(MessageApi);
  private readonly bookingApi = inject(BookingApi);
  private readonly transloco = inject(TranslocoService);
  protected readonly auth = inject(Auth);

  protected readonly bookings = signal<Booking[]>([]);
  protected readonly messages = signal<Message[]>([]);
  protected readonly selected = signal<Booking | null>(null);
  protected readonly error = signal<string | null>(null);
  protected reply = '';

  constructor() {
    this.bookingApi.list().subscribe({
      next: (response) => {
        this.bookings.set(response.data);
        if (response.data.length > 0) {
          this.select(response.data[0]);
        }
      },
      error: () => this.error.set(this.transloco.translate('bookings.loadFailed')),
    });
  }

  select(booking: Booking): void {
    this.selected.set(booking);
    this.error.set(null);

    this.messageApi.list(booking.id).subscribe({
      next: (response) => this.messages.set([...response.data].reverse()),
      error: () => this.error.set('Could not load messages.'),
    });
  }

  send(): void {
    const booking = this.selected();
    const body = this.reply.trim();

    if (!booking || body === '') {
      return;
    }

    this.messageApi.send(booking.id, body).subscribe({
      next: () => {
        this.reply = '';
        this.select(booking);
      },
      error: () => this.error.set('Could not send the message.'),
    });
  }
}
