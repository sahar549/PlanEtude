// src/app/app.component.ts

import { CommonModule } from '@angular/common';
import { Component } from '@angular/core';
import { RouterModule } from '@angular/router';
import { ChatComponent } from './components/chat/chat.component';

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [CommonModule, RouterModule], // ✅ Ajout de CommonModule ici
  templateUrl: './app.component.html',
  styleUrls: ['./app.component.css'],

})
export class AppComponent {
  title = 'Gestion Plans d\'Étude';
  currentUser = {
    name: 'Sahar Torai',
    role: 'Chef de Département',
    email: 'Sahar@gmail.com'
  };
}
