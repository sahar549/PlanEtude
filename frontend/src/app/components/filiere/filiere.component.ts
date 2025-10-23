import { Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup, Validators } from '@angular/forms';
import { Router, ActivatedRoute, RouterModule } from '@angular/router';
import { FiliereService , Filiere } from '../../services/filiere.service';
import { CommonModule } from '@angular/common';
import { ReactiveFormsModule, FormsModule } from '@angular/forms'; // ← ici

@Component({
  standalone: true,
  selector: 'app-filiere',
  templateUrl: './filiere.component.html',
  styleUrls: ['./filiere.css'],
    imports: [CommonModule, ReactiveFormsModule, FormsModule,RouterModule] // ← AJOUTE CECI
})
export class FiliereComponent implements OnInit {
  filiereForm: FormGroup;
  isEditMode = false;
  filiereId: number | null = null;
  loading = false;
  error = '';
  
  niveauxOptions = [
    'Licence',
    'Master', 
    'Doctorat',
    'Diplôme National d\'Ingénieur',
    'Diplôme Universitaire de Technologie'
  ];

  constructor(
    private fb: FormBuilder,
    private filiereService: FiliereService,
    private router: Router,
    private route: ActivatedRoute
  ) {
    this.filiereForm = this.fb.group({
      nom: ['', [Validators.required, Validators.maxLength(255)]],
      code: ['', [Validators.required, Validators.maxLength(50)]],
      niveau: ['Licence', Validators.required]
    });
  }

  ngOnInit(): void {
    // Vérifier si on est en mode édition
    this.route.params.subscribe(params => {
      if (params['id']) {
        this.isEditMode = true;
        this.filiereId = +params['id'];
        this.loadFiliere();
      }
    });
  }

  loadFiliere(): void {
    if (this.filiereId) {
      this.loading = true;
      this.filiereService.getFiliere(this.filiereId).subscribe({
        next: (filiere) => {
          this.filiereForm.patchValue({
            nom: filiere.nom,
            code: filiere.code,
            niveau: filiere.niveau
          });
          this.loading = false;
        },
        error: (error) => {
          this.error = 'Erreur lors du chargement de la filière';
          this.loading = false;
          console.error('Erreur:', error);
        }
      });
    }
  }

  onSubmit(): void {
    if (this.filiereForm.valid) {
      this.loading = true;
      this.error = '';
      
      const filiereData = this.filiereForm.value;
      
      const operation = this.isEditMode 
        ? this.filiereService.updateFiliere(this.filiereId!, filiereData)
        : this.filiereService.createFiliere(filiereData);

      operation.subscribe({
        next: (response) => {
          console.log(response.message);
          this.router.navigate(['/filieres']);
        },
        error: (error) => {
          this.error = error.error?.message || 'Erreur lors de l\'opération';
          this.loading = false;
          console.error('Erreur:', error);
        }
      });
    } else {
      this.markFormGroupTouched();
    }
  }

  onCancel(): void {
    this.router.navigate(['/filieres']);
  }

  private markFormGroupTouched(): void {
    Object.keys(this.filiereForm.controls).forEach(key => {
      this.filiereForm.get(key)?.markAsTouched();
    });
  }

  // Getters pour faciliter l'accès aux contrôles dans le template
  get nom() { return this.filiereForm.get('nom'); }
  get code() { return this.filiereForm.get('code'); }
  get niveau() { return this.filiereForm.get('niveau'); }
}