import { Routes } from '@angular/router';
import { authGuard } from './core/auth-guard';
import { Login } from './pages/login/login';
import { Properties } from './pages/properties/properties';

export const routes: Routes = [
  { path: 'login', component: Login },
  { path: 'properties', component: Properties, canActivate: [authGuard] },
  { path: '', pathMatch: 'full', redirectTo: 'properties' },
  { path: '**', redirectTo: 'properties' },
];
