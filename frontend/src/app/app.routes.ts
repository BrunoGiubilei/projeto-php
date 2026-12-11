import { Routes } from '@angular/router';
import { authGuard } from './core/auth-guard';
import { Bookings } from './pages/bookings/bookings';
import { Dashboard } from './pages/dashboard/dashboard';
import { Guests } from './pages/guests/guests';
import { Invoices } from './pages/invoices/invoices';
import { Login } from './pages/login/login';
import { Messages } from './pages/messages/messages';
import { Properties } from './pages/properties/properties';
import { PropertyDetail } from './pages/properties/property-detail';

export const routes: Routes = [
  { path: 'login', component: Login },
  { path: '', component: Dashboard, canActivate: [authGuard] },
  { path: 'properties', component: Properties, canActivate: [authGuard] },
  { path: 'properties/:id', component: PropertyDetail, canActivate: [authGuard] },
  { path: 'bookings', component: Bookings, canActivate: [authGuard] },
  { path: 'guests', component: Guests, canActivate: [authGuard] },
  { path: 'messages', component: Messages, canActivate: [authGuard] },
  { path: 'invoices', component: Invoices, canActivate: [authGuard] },
  { path: '**', redirectTo: '' },
];
