import { Component, inject, signal } from '@angular/core';
import {
  Router,
  RouterLink,
  RouterLinkActive,
  RouterOutlet,
} from '@angular/router';
import { TranslocoModule, TranslocoService } from '@jsverse/transloco';
import { Auth } from './core/auth';

const LANG_KEY = 'stayflow.lang';

@Component({
  imports: [RouterOutlet, RouterLink, RouterLinkActive, TranslocoModule],
  selector: 'app-root',
  styleUrl: './app.scss',
  templateUrl: './app.html',
})
export class App {
  protected readonly auth = inject(Auth);
  private readonly router = inject(Router);
  private readonly transloco = inject(TranslocoService);

  protected readonly languages = ['en', 'pt', 'es'];
  protected readonly language = signal(localStorage.getItem(LANG_KEY) ?? 'en');

  constructor() {
    this.transloco.setActiveLang(this.language());

    if (this.auth.isAuthenticated()) {
      this.auth.me().subscribe({
        error: () => this.auth.clearSession(),
      });
    }
  }

  changeLanguage(lang: string): void {
    localStorage.setItem(LANG_KEY, lang);
    this.language.set(lang);
    this.transloco.setActiveLang(lang);
  }

  logout(): void {
    this.auth.logout().subscribe({
      complete: () => this.router.navigateByUrl('/login'),
      error: () => {
        this.auth.clearSession();
        this.router.navigateByUrl('/login');
      },
    });
  }
}
