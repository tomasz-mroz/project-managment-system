import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ReactiveFormsModule, FormBuilder, FormGroup, Validators, FormControl } from '@angular/forms';
import { MatButtonModule } from '@angular/material/button';
import { MatIconModule } from '@angular/material/icon';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatInputModule } from '@angular/material/input';
import { MatCardModule } from '@angular/material/card';
import { MatSlideToggleModule } from '@angular/material/slide-toggle';
import { MatSelectModule } from '@angular/material/select';
import { MatSnackBar } from '@angular/material/snack-bar';
import { Router } from '@angular/router';
import {ProjectService} from '../../../shared/services/project.service';

@Component({
  selector: 'app-project-add',
  standalone: true,
  imports: [
    CommonModule,
    ReactiveFormsModule,
    MatButtonModule,
    MatIconModule,
    MatFormFieldModule,
    MatInputModule,
    MatCardModule,
    MatSlideToggleModule,
    MatSelectModule
  ],
  templateUrl: './project-add.component.html',
  styleUrl: './project-add.component.scss'
})
export class ProjectAddComponent {
  projectForm: FormGroup;
  processingRequest = false;

  // Kontrolki formularza
  nameControl: FormControl;
  descriptionControl: FormControl;
  startDateControl: FormControl;
  endDateControl: FormControl;
  statusControl: FormControl;
  priorityControl: FormControl;
  publicControl: FormControl;
  archivedControl: FormControl;

  constructor(
    private fb: FormBuilder,
    private router: Router,
    private snackBar: MatSnackBar,
    private projectService: ProjectService,
  ) {
    this.projectForm = this.fb.group({
      name: this.nameControl = fb.control('', [Validators.required, Validators.maxLength(100)]),
      description: this.descriptionControl = fb.control('', [Validators.maxLength(500)]),
      startDate: this.startDateControl = fb.control('', [Validators.required]),
      endDate: this.endDateControl = fb.control(''),
      status: this.statusControl = fb.control('active', [Validators.required]),
      priority: this.priorityControl = fb.control('medium', [Validators.required]),
      public: this.publicControl = fb.control(false),
      archived: this.archivedControl = fb.control(false),
    });

    const today = new Date().toISOString().split('T')[0];
    this.startDateControl.setValue(today);
  }

  save(): void {
    if (this.projectForm.invalid) {
      this.projectForm.markAllAsTouched();
      this.snackBar.open('Wypełnij wszystkie wymagane pola', 'OK', { duration: 3000 });
      return;
    }

    this.processingRequest = true;

    this.projectService.createProject(this.projectForm.value).subscribe({
      next: () => {
        this.snackBar.open('Projekt został zapisany', 'OK', { duration: 2000 });
        this.router.navigate(['/projekty']);
      },
      error: () => {
        this.processingRequest = false;
        this.snackBar.open('Błąd podczas zapisu projektu', 'OK', { duration: 3000 });
      }
    });
  }

  cancel(): void {
    this.router.navigate(['/projekty']);
  }
}
