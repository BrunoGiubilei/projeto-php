import { Component, inject, signal } from '@angular/core';
import { RouterLink } from '@angular/router';
import { MatDialog } from '@angular/material/dialog';
import { TranslocoModule, TranslocoService } from '@jsverse/transloco';
import { Auth } from '../../core/auth';
import { Property, PropertyApi, PropertyPayload } from '../../core/property';
import { PropertyDialog, PropertyDialogData } from './property-dialog';

@Component({
  imports: [RouterLink, TranslocoModule],
  selector: 'app-properties',
  styleUrl: './properties.scss',
  templateUrl: './properties.html',
})
export class Properties {
  private readonly propertyApi = inject(PropertyApi);
  private readonly dialog = inject(MatDialog);
  private readonly transloco = inject(TranslocoService);
  protected readonly auth = inject(Auth);

  protected readonly properties = signal<Property[]>([]);
  protected readonly error = signal<string | null>(null);

  constructor() {
    this.load();
  }

  load(): void {
    this.propertyApi.list().subscribe({
      next: (response) => this.properties.set(response.data),
      error: () => this.error.set(this.transloco.translate('properties.loadFailed')),
    });
  }

  openDialog(property?: Property): void {
    const ref = this.dialog.open<PropertyDialog, PropertyDialogData, PropertyPayload>(
      PropertyDialog,
      { data: { property }, width: '480px' },
    );

    ref.afterClosed().subscribe((result) => {
      if (!result) {
        return;
      }

      const request = property
        ? this.propertyApi.update(property.id, result)
        : this.propertyApi.create(result);

      request.subscribe({
        next: () => this.load(),
        error: (response) => this.showError(response),
      });
    });
  }

  remove(property: Property): void {
    if (!window.confirm(`Delete ${property.name}?`)) {
      return;
    }

    this.propertyApi.delete(property.id).subscribe({
      next: () => this.load(),
      error: (response) => this.showError(response),
    });
  }

  private showError(response: { error?: { message?: string } }): void {
    this.error.set(response.error?.message ?? 'Unexpected error.');
  }
}
