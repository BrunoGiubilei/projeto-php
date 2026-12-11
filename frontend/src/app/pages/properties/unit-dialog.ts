import { Component, inject } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { MatDialogModule, MatDialogRef, MAT_DIALOG_DATA } from '@angular/material/dialog';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatInputModule } from '@angular/material/input';
import { MatSelectModule } from '@angular/material/select';
import { TranslocoModule } from '@jsverse/transloco';
import { Unit, UnitPayload } from '../../core/unit';

export interface UnitDialogData {
  unit?: Unit;
}

@Component({
  imports: [
    FormsModule,
    MatDialogModule,
    MatFormFieldModule,
    MatInputModule,
    MatSelectModule,
    TranslocoModule,
  ],
  selector: 'app-unit-dialog',
  templateUrl: './unit-dialog.html',
})
export class UnitDialog {
  protected readonly data = inject<UnitDialogData>(MAT_DIALOG_DATA);
  protected readonly dialogRef = inject(MatDialogRef<UnitDialog, UnitPayload>);

  protected form: UnitPayload = {
    name: this.data.unit?.name ?? '',
    code: this.data.unit?.code ?? '',
    capacity: this.data.unit?.capacity ?? 1,
    base_price: Number(this.data.unit?.base_price ?? 0),
    status: this.data.unit?.status ?? 'active',
  };

  save(): void {
    this.dialogRef.close(this.form);
  }
}
