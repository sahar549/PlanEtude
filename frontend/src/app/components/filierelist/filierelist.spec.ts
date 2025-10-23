import { Component, OnInit } from '@angular/core';
import { Router, RouterModule } from '@angular/router';
import { FiliereService, Filiere } from '../../services/filiere.service';
import { CommonModule } from '@angular/common';

@Component({
  standalone: true,
  selector: 'app-filierelist',
  templateUrl: './filierelist.component.html',
  styleUrls: ['./filierelist.component.css'],
  imports: [CommonModule, RouterModule]
})
export class FiliereListComponent implements OnInit {
  filieres: Filiere[] = [];
  loading = false;
  error = '';

  constructor(
    private filiereService: FiliereService,
    private router: Router
  ) {}

  ngOnInit(): void {
    this.loadFilieres();
  }

  loadFilieres(): void {
    this.loading = true;
    this.error = '';
    
    this.filiereService.getAllFilieres().subscribe({
      next: (filieres) => {
        this.filieres = filieres;
        this.loading = false;
      },
      error: (error) => {
        this.error = 'Erreur lors du chargement des filières';
        this.loading = false;
        console.error('Erreur:', error);
      }
    });
  }

  onEdit(filiere: Filiere): void {
    this.router.navigate(['/filieres/edit', filiere.id]);
  }

  onDelete(filiere: Filiere): void {
    if (confirm(`Êtes-vous sûr de vouloir supprimer la filière "${filiere.nom}" ?`)) {
      this.filiereService.deleteFiliere(filiere.id!).subscribe({
        next: (response) => {
          console.log('Filière supprimée:', response.message);
          // Recharger la liste après suppression
          this.loadFilieres();
        },
        error: (error) => {
          this.error = error.error?.message || 'Erreur lors de la suppression';
          console.error('Erreur lors de la suppression:', error);
        }
      });
    }
  }

  onAdd(): void {
    this.router.navigate(['/filieres/add']);
  }

  // Méthode pour formater le nom complet de la filière
  getFullName(filiere: Filiere): string {
    return `${filiere.code}-${filiere.nom} [${filiere.niveau}]`;
  }
}