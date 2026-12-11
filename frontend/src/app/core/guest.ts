import { Service, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { API_URL, Paginated } from './api';

export interface Guest {
  id: number;
  first_name: string;
  last_name: string;
  email: string;
  phone: string | null;
  document: string | null;
  bookings_count?: number;
}

export interface GuestPayload {
  first_name: string;
  last_name: string;
  email: string;
  phone?: string | null;
}

@Service()
export class GuestApi {
  private readonly http = inject(HttpClient);

  list() {
    return this.http.get<Paginated<Guest>>(`${API_URL}/guests`);
  }

  create(payload: GuestPayload) {
    return this.http.post<{ data: Guest }>(`${API_URL}/guests`, payload);
  }

  update(id: number, payload: Partial<GuestPayload>) {
    return this.http.patch<{ data: Guest }>(`${API_URL}/guests/${id}`, payload);
  }

  delete(id: number) {
    return this.http.delete<void>(`${API_URL}/guests/${id}`);
  }
}
