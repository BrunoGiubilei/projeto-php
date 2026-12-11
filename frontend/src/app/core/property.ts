import { Service, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { API_URL, Paginated } from './api';

export interface Property {
  id: number;
  name: string;
  address_line: string;
  city: string;
  country: string;
  units_count?: number;
}

@Service()
export class PropertyApi {
  private readonly http = inject(HttpClient);

  list() {
    return this.http.get<Paginated<Property>>(`${API_URL}/properties`);
  }
}
