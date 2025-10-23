import { NgModule } from '@angular/core';
import { RouterModule, Routes } from '@angular/router';

import { PlanGeneratorComponent } from './components/plan-generator/plan-generator.component';
import { FiliereComponent } from './components/filiere/filiere.component';
import { FiliereListComponent } from './components/filierelist/filierelist.component';

const routes: Routes = [
  { path: '', redirectTo: '/filieres', pathMatch: 'full' },
  { path: 'plan-generator', component: PlanGeneratorComponent },
  
  // Routes pour les filières
  { path: 'filieres', component: FiliereListComponent }, // Liste des filières
  { path: 'filieres/add', component: FiliereComponent }, // Ajouter une filière
  { path: 'filieres/edit/:id', component: FiliereComponent }, // Éditer une filière
  
  { path: '**', redirectTo: '/filieres' }
];

@NgModule({
  imports: [RouterModule.forRoot(routes)],
  exports: [RouterModule]
})
export class AppRoutingModule { }