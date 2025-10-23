import { NgModule } from '@angular/core';
import { BrowserModule } from '@angular/platform-browser';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { AppRoutingModule } from './app-routing.module';
import { AppComponent } from './app.component';
import { PlanGeneratorComponent } from './components/plan-generator/plan-generator.component';
import { FiliereComponent } from './components/filiere/filiere.component';
import { FiliereListComponent } from './components/filierelist/filierelist.component';

import { FiliereService } from './services/filiere.service';
import { ReactiveFormsModule } from '@angular/forms';
import { ChatComponent } from './components/chat/chat.component';

@NgModule({
  declarations: [
   
  ],
  imports: [
    ReactiveFormsModule,  // <-- Ajoute ça ici
    CommonModule,         // pour *ngIf, *ngFor
    BrowserModule,
    AppRoutingModule,
    FormsModule,
    PlanGeneratorComponent,
    FiliereComponent,
    AppComponent,
    FiliereListComponent,
    ChatComponent
  ],
   providers: [
    FiliereService
  ],
  bootstrap: [AppComponent]
})
export class AppModule { }
