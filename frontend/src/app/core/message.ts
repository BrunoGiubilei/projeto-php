import { Service, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { API_URL, Paginated } from './api';

export interface Message {
  id: number;
  booking_id: number;
  channel: string;
  direction: 'in' | 'out';
  body: string;
  sent_at: string;
}

@Service()
export class MessageApi {
  private readonly http = inject(HttpClient);

  list(bookingId?: number) {
    const query = bookingId ? `?booking_id=${bookingId}` : '';

    return this.http.get<Paginated<Message>>(`${API_URL}/messages${query}`);
  }

  send(bookingId: number, body: string) {
    return this.http.post<{ data: Message }>(`${API_URL}/messages`, {
      booking_id: bookingId,
      body,
    });
  }
}
