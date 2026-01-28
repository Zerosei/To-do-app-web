import { Component } from '@angular/core';
import { RouterLink } from "@angular/router";
import { AuthStore } from '../../services/auth-store';
import { ToastService } from '../../services/toast-service';
import { Router } from '@angular/router';

@Component({
  selector: 'app-navbar',
  imports: [RouterLink],
  templateUrl: './navbar.html',
  styleUrl: './navbar.css'
})
export class Navbar {
  constructor(public readonly auth: AuthStore, private readonly toast: ToastService, private readonly router:Router) {}

  logout(event: MouseEvent): void {
    event.preventDefault();
    this.auth.clearSession();
    this.toast.success('Sesión cerrada');
    this.router.navigateByUrl('/')
  }
}
