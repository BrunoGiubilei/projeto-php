import { Service, inject, signal } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { tap } from 'rxjs';
import { API_URL } from './api';

export interface User {
  id: number;
  name: string;
  email: string;
  role: 'admin' | 'operator' | 'viewer';
}

interface AuthResponse {
  data: User;
  token: string;
}

const TOKEN_KEY = 'stayflow.token';
const USER_KEY = 'stayflow.user';

@Service()
export class Auth {
  private readonly http = inject(HttpClient);

  readonly token = signal<string | null>(localStorage.getItem(TOKEN_KEY));
  readonly user = signal<User | null>(this.storedUser());

  login(email: string, password: string) {
    return this.http
      .post<AuthResponse>(`${API_URL}/login`, { email, password })
      .pipe(tap((response) => this.setSession(response)));
  }

  me() {
    return this.http
      .get<{ data: User }>(`${API_URL}/me`)
      .pipe(tap((response) => this.storeUser(response.data)));
  }

  logout() {
    return this.http
      .post<void>(`${API_URL}/logout`, {})
      .pipe(tap(() => this.clearSession()));
  }

  isAuthenticated(): boolean {
    return this.token() !== null;
  }

  hasRole(...roles: User['role'][]): boolean {
    const role = this.user()?.role;

    return role !== undefined && roles.includes(role);
  }

  clearSession(): void {
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
    this.token.set(null);
    this.user.set(null);
  }

  private setSession(response: AuthResponse): void {
    localStorage.setItem(TOKEN_KEY, response.token);
    this.token.set(response.token);
    this.storeUser(response.data);
  }

  private storeUser(user: User): void {
    localStorage.setItem(USER_KEY, JSON.stringify(user));
    this.user.set(user);
  }

  private storedUser(): User | null {
    const raw = localStorage.getItem(USER_KEY);

    return raw ? (JSON.parse(raw) as User) : null;
  }
}
