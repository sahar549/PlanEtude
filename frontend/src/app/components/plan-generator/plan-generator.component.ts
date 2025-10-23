// src/app/components/plan-generator/plan-generator.component.ts
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { RouterModule } from '@angular/router';
import { PlanEtudeService, Filiere, Ue, Ecue, GenerationOptions } from '../../services/plan-etude.service';

export interface PlanGenerationOptions extends GenerationOptions {
  typeGeneration: 'resume' | 'detaille';
}

@Component({
  selector: 'app-plan-generator',
  standalone: true,
  imports: [CommonModule, FormsModule, RouterModule],
  templateUrl: './plan-generator.component.html',
  styleUrls: ['./plan-generator.css']
})
export class PlanGeneratorComponent implements OnInit {
  filieres: Filiere[] = [];
  selectedFiliere: number | null = null;
  ues: Ue[] = [];
  ecues: Ecue[] = [];
  planData: any = null;
  
  generationOptions: PlanGenerationOptions = {
    includeObjectifs: false,
    includePrerequis: false, // CORRIGÉ ICI
    includeDescriptifs: false,
    includeHeuresDetails: true,
    includeCredits: true,
    typeGeneration: 'resume'
  };

  constructor(private planEtudeService: PlanEtudeService) { }

  ngOnInit(): void {
    this.loadData();
  }

  loadData(): void {
    this.planEtudeService.getFilieres().subscribe({
      next: (response) => this.filieres = response.data,
      error: (error) => console.error('Erreur chargement filières:', error)
    });

    this.planEtudeService.getUesByFiliere(1).subscribe({
      next: (response) => this.ues = response.data.flatMap(group => group.ues),
      error: (error) => console.error('Erreur chargement UEs:', error)
    });
  }

  onFiliereChange(): void {
    if (this.selectedFiliere) {
      this.loadPlanData();
    }
  }

  loadPlanData(): void {
    if (!this.selectedFiliere) return;
    
    this.planEtudeService.getPlanByFiliere(this.selectedFiliere).subscribe({
      next: (response) => {
        this.planData = response.data;
        this.ues = response.data.ues;
        this.ecues = response.data.ecues;
      },
      error: (error) => console.error('Erreur chargement plan:', error)
    });
  }

  onTypeGenerationChange(type: 'resume' | 'detaille'): void {
    this.generationOptions.typeGeneration = type;
    
    if (type === 'resume') {
      this.generationOptions.includeObjectifs = false;
      this.generationOptions.includePrerequis = false; // CORRIGÉ ICI
      this.generationOptions.includeDescriptifs = false;
    }
  }

  generatePlan(): void {
    if (!this.selectedFiliere) {
      alert('Veuillez sélectionner une filière');
      return;
    }

    const request = {
      filiere_id: this.selectedFiliere,
      type_generation: this.generationOptions.typeGeneration,
      options: {
        includeObjectifs: this.generationOptions.includeObjectifs,
        includePrerequis: this.generationOptions.includePrerequis, // CORRIGÉ ICI
        includeDescriptifs: this.generationOptions.includeDescriptifs,
        includeHeuresDetails: this.generationOptions.includeHeuresDetails,
        includeCredits: this.generationOptions.includeCredits
      }
    };

    this.planEtudeService.generatePlan(request).subscribe({
      next: (response) => {
        alert('Plan généré avec succès!');
        window.open(response.pdf_url, '_blank');
      },
      error: (error) => {
        console.error('Erreur génération:', error);
        alert('Erreur lors de la génération');
      }
    });
  }

  getSelectedFiliere(): Filiere | undefined {
    return this.filieres.find(f => f.id == this.selectedFiliere);
  }

  getUEsByFiliere(): Ue[] {
    return this.ues || [];
  }

  getECUEsByUE(ueId: number): Ecue[] {
    return this.ecues.filter(ecue => ecue.ue_id === ueId);
  }

  getObjectifsByECUE(ecueId: number): string[] {
    const ecue = this.ecues.find(e => e.id === ecueId);
    return ecue?.objectifs?.map(obj => obj.contenu) || [];
  }

  getPrerequisByECUE(ecueId: number): string[] {
    const ecue = this.ecues.find(e => e.id === ecueId);
    return ecue?.prerequis?.map(pre => pre.contenu) || [];
  }

  getDescriptifsByECUE(ecueId: number): string[] {
    const ecue = this.ecues.find(e => e.id === ecueId);
    return ecue?.descriptifs?.map(desc => desc.contenu) || [];
  }
}