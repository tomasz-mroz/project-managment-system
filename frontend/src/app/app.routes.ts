import { Routes } from '@angular/router';
import {LoginComponent} from './pages/login/login.component';
import {LayoutComponent} from './pages/layout/layout.component';
import {DashboardComponent} from './pages/dashboard/dashboard.component';
import {ProjectAddComponent} from './pages/project/project-add/project-add.component';
import {ProjectListComponent} from './pages/project/project-list/project-list.component';

export const routes: Routes = [
  {
    path:'',
    redirectTo: 'login',
    pathMatch:'full',
  },
  {
    path:'login',
    component:LoginComponent,
  },
  {
    path:'',
    component:LayoutComponent,
    children:[
      {
        path:'dashboard',
        component:DashboardComponent,
      },
      {
        path:'projekt-dodaj',
        component:ProjectAddComponent,
      },
      {
        path:'projekt-lista',
        component:ProjectListComponent,
      },
    ]
  }
];
