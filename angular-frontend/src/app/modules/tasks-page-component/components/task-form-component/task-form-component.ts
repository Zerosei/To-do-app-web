import { CommonModule } from '@angular/common';
import { Component, OnInit, EventEmitter, Output } from '@angular/core';
import { ReactiveFormsModule, FormBuilder, FormGroup, Validators } from '@angular/forms';

@Component({
  selector: 'app-task-form-component',
  imports: [ReactiveFormsModule, CommonModule],
  templateUrl: './task-form-component.html',
  styleUrl: './task-form-component.css'
})
export class TaskFormComponent implements OnInit {
  form!: FormGroup;

  constructor(private readonly fb: FormBuilder) {}

  ngOnInit(): void {
    this.form = this.fb.group({
      titulo: ["", [Validators.required, Validators.minLength(3)]],
      descripcion: ["", [Validators.maxLength(500)]],
      estado: ["pendiente", [Validators.required]],
      fechaLimite: [null],
    });
  }

  @Output() submitted = new EventEmitter<any>();

  onSubmit(): void {
    if (this.form.invalid) {
      this.form.markAllAsTouched();
      return;
    }
    this.submitted.emit(this.form.getRawValue());
  }

}
