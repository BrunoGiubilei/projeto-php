import { Routes } from '@angular/router';
import { authGuard } from './core/auth-guard';
import { Bookings } from './pages/bookings/bookings';
import { Dashboard } from './pages/dashboard/dashboard';
import { Guests } from './pages/guests/guests';
import { Invoices } from './pages/invoices/invoices';
import { Login } from './pages/login/login';
import { Properties } from './pages/properties/properties';

export const routes: Routes = [
  { path: 'login', component: Login },
  { path: 'properties', component: Properties, canActivate: [authGuard] },
  { path: 'bookings', component: Bookings, canActivate: [authGuard] },
  { path: 'guests', component: Guests, canActivate: [authGuard] },
  { path: 'invoices', component: Invoices, canActivate: [authGuard] },
  { path: 'dashboard', component: Dashboard, canActivate: [authGuard] },
  { path: '', pathMatch: 'full', redirectTo: 'properties' },
  { path: '**', redirectTo: 'properties' },
];
