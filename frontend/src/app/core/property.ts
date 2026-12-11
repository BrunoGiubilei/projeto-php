import { Service, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { API_URL, Paginated } from './api';
import { Unit } from './unit';

export interface Property {
  id: number;
  name: string;
  address_line: string;
  city: string;
  country: string;
  units_count?: number;
  units?: Unit[];
}

export interface PropertyPayload {
  name: string;
  address_line: string;
  city: string;
  country: string;
}

@Service()
export class PropertyApi {
  private readonly http = inject(HttpClient);

  list() {
    return this.http.get<Paginated<Property>>(`${API_URL}/properties`);
  }

  show(id: number) {
    return this.http.get<{ data: Property }>(`${API_URL}/properties/${id}`);
  }

  create(payload: PropertyPayload) {
    return this.http.post<{ data: Property }>(`${API_URL}/properties`, payload);
  }

  update(id: number, payload: Partial<PropertyPayload>) {
    return this.http.patch<{ data: Property }>(`${API_URL}/properties/${id}`, payload);
  }

  delete(id: number) {
    return this.http.delete<void>(`${API_URL}/properties/${id}`);
  }
}
