import { Service, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { API_URL, Paginated } from './api';
import { Guest } from './guest';
import { Unit } from './unit';

export interface Booking {
  id: number;
  unit_id: number;
  guest_id: number;
  check_in: string;
  check_out: string;
  nights: number;
  status: string;
  adults: number;
  children: number;
  total_amount: string;
  unit?: Unit;
  guest?: Guest;
}

export interface BookingPayload {
  unit_id: number;
  guest_id: number;
  check_in: string;
  check_out: string;
  adults: number;
  children: number;
  status: string;
}

@Service()
export class BookingApi {
  private readonly http = inject(HttpClient);

  list(unitId?: number) {
    const query = unitId ? `?unit_id=${unitId}` : '';

    return this.http.get<Paginated<Booking>>(`${API_URL}/bookings${query}`);
  }

  create(payload: BookingPayload) {
    return this.http.post<{ data: Booking }>(`${API_URL}/bookings`, payload);
  }

  updateStatus(id: number, status: string) {
    return this.http.patch<{ data: Booking }>(`${API_URL}/bookings/${id}`, { status });
  }

  delete(id: number) {
    return this.http.delete<void>(`${API_URL}/bookings/${id}`);
  }
}
