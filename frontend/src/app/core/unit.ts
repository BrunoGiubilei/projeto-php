import { Service, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { API_URL, Paginated } from './api';

export interface Unit {
  id: number;
  property_id: number;
  name: string;
  code: string;
  capacity: number;
  base_price: string;
  status: string;
  property_name?: string;
}

@Service()
export class UnitApi {
  private readonly http = inject(HttpClient);

  list() {
    return this.http.get<Paginated<Unit>>(`${API_URL}/units`);
  }
}
