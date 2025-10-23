/* src/app/services/data.service.ts

import { Injectable } from '@angular/core';
import { Observable, of } from 'rxjs';
import { 
  Role, User, Filiere, Semestre, PlanEtude, UE, ECUE, 
  Descriptif, Objectif, Prerequis, Commentaire, Notification 
} from '../models/interfaces';

@Injectable({
  providedIn: 'root'
})
export class DataService {

  private mockData = {
    "roles": [
      {
        "id": 1,
        "name": "chef_departement",
        "label": "Chef de Département"
      },
      {
        "id": 2,
        "name": "enseignant_validateur",
        "label": "Enseignant Validateur"
      },
      {
        "id": 3,
        "name": "enseignant_responsable",
        "label": "Enseignant Responsable"
      }
    ],
    "users": [
      {
        "id": 1,
        "name": "Ahmed Ben Ali",
        "email": "ahmed.benali@enis.tn",
        "role_id": 1,
        "created_at": "2024-01-15T08:00:00Z"
      },
      {
        "id": 2,
        "name": "Fatma Gharbi",
        "email": "fatma.gharbi@enis.tn",
        "role_id": 2,
        "created_at": "2024-01-15T08:00:00Z"
      },
      {
        "id": 3,
        "name": "Mohamed Trabelsi",
        "email": "mohamed.trabelsi@enis.tn",
        "role_id": 3,
        "created_at": "2024-01-15T08:00:00Z"
      }
    ],
    "filieres": [
      {
        "id": 1,
        "code": "INFO",
        "nom": " 1ére année Génie Informatique",
        "niveau": "Licence",
        "created_by": 1,
        "chef_departement_id": 1
      },
      {
        "id": 2,
        "code": "GL",
        "nom": " 2éme année genie logiciel ",
        "niveau": "cycle d'igenieur ",
        "created_by": 1,
        "chef_departement_id": 1
      }
    ],
    "semestres": [
      { "id": 1, "nom": "Semestre 1" },
      { "id": 2, "nom": "Semestre 2" },
      { "id": 3, "nom": "Semestre 3" },
      { "id": 4, "nom": "Semestre 4" }
    ],
    "plans_etude": [
      {
        "id": 1,
        "filiere_id": 1,
        "created_at": "2024-01-20T10:00:00Z"
      }
    ],
    "ues": [
      {
        "id": 1,
        "titre": "Mathématiques et Informatique de Base",
        "type": "Fondamentale",
        "semestre_id": 1,
        "plan_etude_id": 1
      },
      {
        "id": 2,
        "titre": "Programmation et Algorithmique",
        "type": "Fondamentale",
        "semestre_id": 1,
        "plan_etude_id": 1
      }
    ],
    "ecues": [
      {
        "id": 1,
        "code": "MAT101",
        "titre": "Mathématiques Discrètes",
        "statut": "validé",
        "ue_id": 1,
        "valide_par": 2,
        "gere_par": 3,
        "hc": 21,
        "htd": 21,
        "htp": 0,
        "credit_ecu": 3,
        "coef_ecu": 3,
        "credit_ue": 6,
        "coef_ue": 6,
        "regime": "Contrôle Continu",
        "moyenne_formula": "CC*0.4 + Examen*0.6",
        "methode_eval": "Contrôle continu + Examen final"
      },
      {
        "id": 2,
        "code": "INFO101",
        "titre": "Introduction à l'Informatique",
        "statut": "validé",
        "ue_id": 1,
        "valide_par": 2,
        "gere_par": 3,
        "hc": 21,
        "htd": 0,
        "htp": 21,
        "credit_ecu": 3,
        "coef_ecu": 3,
        "credit_ue": 6,
        "coef_ue": 6,
        "regime": "Contrôle Continu",
        "moyenne_formula": "CC*0.4 + Examen*0.6",
        "methode_eval": "Projets + Examen pratique"
      }
    ],
    "descriptifs": [
      {
        "id": 1,
        "ecue_id": 1,
        "contenu": "Ce cours couvre les concepts fondamentaux des mathématiques discrètes nécessaires en informatique"
      }
    ],
    "objectifs": [
      {
        "id": 1,
        "ecue_id": 1,
        "contenu": "Maîtriser les concepts de logique mathématique appliqués à l'informatique"
      }
    ],
    "prerequis": [
      {
        "id": 1,
        "ecue_id": 1,
        "contenu": "Mathématiques de niveau Baccalauréat scientifique"
      }
    ]
  };

  constructor() { }

  // Méthodes pour récupérer les données
  getRoles(): Observable<Role[]> {
    return of(this.mockData.roles);
  }

  getUsers(): Observable<User[]> {
    return of(this.mockData.users);
  }

  getFilieres(): Observable<Filiere[]> {
    return of(this.mockData.filieres);
  }

  getSemestres(): Observable<Semestre[]> {
    return of(this.mockData.semestres);
  }

  getPlansEtude(): Observable<PlanEtude[]> {
    return of(this.mockData.plans_etude);
  }

  getUEs(): Observable<UE[]> {
    return of(this.mockData.ues);
  }

  getECUEs(): Observable<ECUE[]> {
    return of(this.mockData.ecues);
  }

  getDescriptifs(): Observable<Descriptif[]> {
    return of(this.mockData.descriptifs);
  }

  getObjectifs(): Observable<Objectif[]> {
    return of(this.mockData.objectifs);
  }

  getPrerequis(): Observable<Prerequis[]> {
    return of(this.mockData.prerequis);
  }

  // Méthodes utilitaires
  getUserById(id: number): User | undefined {
    return this.mockData.users.find(user => user.id === id);
  }

  getFiliereById(id: number): Filiere | undefined {
    return this.mockData.filieres.find(filiere => filiere.id === id);
  }

  getSemestreById(id: number): Semestre | undefined {
    return this.mockData.semestres.find(semestre => semestre.id === id);
  }
}*/