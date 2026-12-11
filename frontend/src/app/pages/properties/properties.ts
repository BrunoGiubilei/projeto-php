import { Component, inject, signal } from '@angular/core';
import { Router } from '@angular/router';
import { Auth } from '../../core/auth';
import { Property, PropertyApi } from '../../core/property';

@Component({
  imports: [],
  selector: 'app-properties',
  styleUrl: './properties.scss',
  templateUrl: './properties.html',
})
export class Properties {
  private readonly propertyApi = inject(PropertyApi);
  private readonly auth = inject(Auth);
  private readonly router = inject(Router);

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

  logout(): void {
    this.auth.logout().subscribe({
      complete: () => this.router.navigateByUrl('/login'),
      error: () => this.router.navigateByUrl('/login'),
    });
  }
}
