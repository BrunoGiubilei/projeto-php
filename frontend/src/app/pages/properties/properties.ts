import { Component, inject, signal } from '@angular/core';
import { Property, PropertyApi } from '../../core/property';

@Component({
  imports: [],
  selector: 'app-properties',
  styleUrl: './properties.scss',
  templateUrl: './properties.html',
})
export class Properties {
  private readonly propertyApi = inject(PropertyApi);

  protected readonly properties = signal<Property[]>([]);
  protected readonly loading = signal(true);
  protected readonly error = signal<string | null>(null);

  constructor() {
    this.propertyApi.list().subscribe({
      next: (response) => {
        this.properties.set(response.data);
        this.loading.set(false);
      },
      error: () => {
        this.error.set('Could not load properties.');
        this.loading.set(false);
      },
    });
  }
}
