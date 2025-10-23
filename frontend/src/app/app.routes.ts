import { Routes } from '@angular/router';
import { PlanGeneratorComponent } from './components/plan-generator/plan-generator.component';
import { FiliereComponent } from './components/filiere/filiere.component';
import { FiliereListComponent } from './components/filierelist/filierelist.component';

export const routes: Routes = [
  { path: '', redirectTo: '/plan-generator', pathMatch: 'full' },
  { path: 'plan-generator', component: PlanGeneratorComponent },
  { path: 'filieres', component: FiliereListComponent },
  { path: 'filieres/add', component: FiliereComponent },
  { path: '**', redirectTo: '/plan-generator' }
];
