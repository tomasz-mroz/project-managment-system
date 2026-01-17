import { Component, inject } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { HttpClient } from '@angular/common/http';
import {Router} from '@angular/router';
import { CommonModule } from '@angular/common';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatInputModule } from '@angular/material/input';
import { MatButtonModule } from '@angular/material/button';
import { MatCardModule } from '@angular/material/card';

@Component({
  selector: 'app-auth',
  standalone: true,
  imports: [
    CommonModule,
    FormsModule,
    MatFormFieldModule,
    MatInputModule,
    MatButtonModule,
    MatCardModule,
  ],
  templateUrl: './login.component.html',
  styleUrls: ['./login.component.scss']
})
export class LoginComponent {
  isLoginMode = true;
  confirmPassword = '';
  registrationMessage = '';
  errorMessage = ''; // 👈 Dodajemy pole na komunikaty błędów

  authObj: any = {
    email: '',
    password: '',
    username: ''
  };

  http = inject(HttpClient);
  router = inject(Router);

  toggleMode() {
    this.isLoginMode = !this.isLoginMode;
    this.authObj = { email: '', password: '', username: '' };
    this.confirmPassword = '';
    this.errorMessage = '';
    this.registrationMessage = '';
  }

  onSubmit() {
    if (this.isLoginMode) {
      this.onLogin();
    } else {
      this.onRegister();
    }
  }

  // Logowanie użytkownika
  onLogin() {
    const loginData = {
      email: this.authObj.email,
      password: this.authObj.password
    };

    this.http.post<any>('/api/login', loginData).subscribe({
      next: (res) => {
        if (res.token) {
          // 🧠 Zapisz token w localStorage
          localStorage.setItem('jwt_token', res.token);

          // 🔁 Przekieruj na dashboard
          this.router.navigate(['/dashboard']);
        } else {
          // Jeśli backend nie zwrócił tokenu
          this.errorMessage = 'Błąd logowania — brak tokenu w odpowiedzi.';
        }
      },
      error: (err) => {
        console.error('Login error:', err);
        if (err.status === 401) {
          this.errorMessage = 'Nieprawidłowy email lub hasło.';
        } else {
          this.errorMessage = 'Wystąpił błąd połączenia z serwerem.';
        }
      }
    });
  }

  // Rejestracja
  onRegister() {
    this.http.post<any>('/api/register', this.authObj).subscribe({
      next: (res) => {
        if (res.success) {
          this.registrationMessage = res.message;
        } else {
          this.errorMessage = res.message || 'Nie udało się zarejestrować.';
        }
      },
      error: () => {
        this.errorMessage = 'Błąd rejestracji. Spróbuj ponownie.';
      }
    });
  }
}
