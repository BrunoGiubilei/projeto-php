import { Component, inject } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { MatDialogModule, MatDialogRef, MAT_DIALOG_DATA } from '@angular/material/dialog';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatInputModule } from '@angular/material/input';
import { TranslocoModule } from '@jsverse/transloco';
import { Property, PropertyPayload } from '../../core/property';

export interface PropertyDialogData {
  property?: Property;
}

@Component({
  imports: [FormsModule, MatDialogModule, MatFormFieldModule, MatInputModule, TranslocoModule],
  selector: 'app-property-dialog',
  templateUrl: './property-dialog.html',
})
export class PropertyDialog {
  protected readonly data = inject<PropertyDialogData>(MAT_DIALOG_DATA);
  protected readonly dialogRef = inject(MatDialogRef<PropertyDialog, PropertyPayload>);

  protected form: PropertyPayload = {
    name: this.data.property?.name ?? '',
    address_line: this.data.property?.address_line ?? '',
    city: this.data.property?.city ?? '',
    country: this.data.property?.country ?? '',
  };

  save(): void {
    this.dialogRef.close(this.form);
  }
}
