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

export interface UnitPayload {
  name: string;
  code: string;
  capacity: number;
  base_price: number;
  status: string;
}

@Service()
export class UnitApi {
  private readonly http = inject(HttpClient);

  list() {
    return this.http.get<Paginated<Unit>>(`${API_URL}/units`);
  }

  create(propertyId: number, payload: UnitPayload) {
    return this.http.post<{ data: Unit }>(`${API_URL}/properties/${propertyId}/units`, payload);
  }

  update(propertyId: number, unitId: number, payload: Partial<UnitPayload>) {
    return this.http.patch<{ data: Unit }>(
      `${API_URL}/properties/${propertyId}/units/${unitId}`,
      payload,
    );
  }

  delete(propertyId: number, unitId: number) {
    return this.http.delete<void>(`${API_URL}/properties/${propertyId}/units/${unitId}`);
  }
}
