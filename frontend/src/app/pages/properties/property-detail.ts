import { Component, inject, signal } from '@angular/core';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { MatDialog } from '@angular/material/dialog';
import { TranslocoModule, TranslocoService } from '@jsverse/transloco';
import { Auth } from '../../core/auth';
import { Property, PropertyApi, PropertyPayload } from '../../core/property';
import { Unit, UnitApi, UnitPayload } from '../../core/unit';
import { PropertyDialog, PropertyDialogData } from './property-dialog';
import { UnitDialog, UnitDialogData } from './unit-dialog';

@Component({
  imports: [RouterLink, TranslocoModule],
  selector: 'app-property-detail',
  styleUrl: './property-detail.scss',
  templateUrl: './property-detail.html',
})
export class PropertyDetail {
  private readonly route = inject(ActivatedRoute);
  private readonly propertyApi = inject(PropertyApi);
  private readonly unitApi = inject(UnitApi);
  private readonly dialog = inject(MatDialog);
  private readonly transloco = inject(TranslocoService);
  protected readonly auth = inject(Auth);

  protected readonly property = signal<Property | null>(null);
  protected readonly error = signal<string | null>(null);
  private readonly propertyId = Number(this.route.snapshot.paramMap.get('id'));

  constructor() {
    this.load();
  }

  load(): void {
    this.propertyApi.show(this.propertyId).subscribe({
      next: (response) => this.property.set(response.data),
      error: () => this.error.set(this.transloco.translate('properties.loadFailed')),
    });
  }

  editProperty(): void {
    const property = this.property();
    if (!property) {
      return;
    }

    const ref = this.dialog.open<PropertyDialog, PropertyDialogData, PropertyPayload>(
      PropertyDialog,
      { data: { property }, width: '480px' },
    );

    ref.afterClosed().subscribe((result) => {
      if (!result) {
        return;
      }

      this.propertyApi.update(property.id, result).subscribe({
        next: () => this.load(),
        error: (response) => this.showError(response),
      });
    });
  }

  openUnitDialog(unit?: Unit): void {
    const ref = this.dialog.open<UnitDialog, UnitDialogData, UnitPayload>(
      UnitDialog,
      { data: { unit }, width: '480px' },
    );

    ref.afterClosed().subscribe((result) => {
      if (!result) {
        return;
      }

      const request = unit
        ? this.unitApi.update(this.propertyId, unit.id, result)
        : this.unitApi.create(this.propertyId, result);

      request.subscribe({
        next: () => this.load(),
        error: (response) => this.showError(response),
      });
    });
  }

  removeUnit(unit: Unit): void {
    if (!window.confirm(`Delete ${unit.name}?`)) {
      return;
    }

    this.unitApi.delete(this.propertyId, unit.id).subscribe({
      next: () => this.load(),
      error: (response) => this.showError(response),
    });
  }

  private showError(response: { error?: { message?: string } }): void {
    this.error.set(response.error?.message ?? 'Unexpected error.');
  }
}
