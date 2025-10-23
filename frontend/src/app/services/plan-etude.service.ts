// services/plan-etude.service.ts
import { Injectable } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable } from 'rxjs';

// Interfaces basées sur vos Laravel Resources
export interface Filiere {
  id: number;
  code: string;
  nom: string;
  niveau: string;
  created_by: number;
  chef_departement_id: number;
  administrateur?: {
    id: number;
    name: string;
    email: string;
  };
  createur?: {
    id: number;
    name: string;
    email: string;
  };
  created_at?: string;
  updated_at?: string;
}

export interface Semestre {
  id: number;
  nom: string;
}

export interface Objectif {
  id: number;
  contenu: string;
}

export interface Prerequis {
  id: number;
  contenu: string;
}

export interface Descriptif {
  id: number;
  contenu: string;
}

export interface Ecue {
  id: number;
  code: string;
  titre: string;
  semestre_id: number;
  ue_id: number;
  valide_par?: number;
  gere_par?: number;
  hc: number;
  htd: number;
  htp: number;
  credit_ecu: number;
  coef_ecu: number;
  credit_ue: number;
  coef_ue: number;
  regime: string;
  moyenne_formula?: string;
  methode_eval: string;
  statut: string;
  validateur?: {
    id: number;
    name: string;
    email: string;
  };
  gestionnaire?: {
    id: number;
    name: string;
    email: string;
  };
  objectifs?: Objectif[];
  prerequis?: Prerequis[];
  descriptifs?: Descriptif[];
  created_at?: string;
  updated_at?: string;
}

export interface Ue {
  id: number;
  titre: string;
  type: string;
  semestre_id: number;
  plan_etude_id: number;
  semestre?: {
    id: number;
    nom: string;
  };
  ecues: Ecue[];
  created_at?: string;
  updated_at?: string;
}

export interface PlanEtude {
  id: number;
  filiere_id: number;
  created_at?: string;
  updated_at?: string;
}

export interface PlanData {
  filiere: Filiere;
  plan_etude: PlanEtude;
  ues: Ue[];
  ecues: Ecue[];
}

export interface GenerationOptions {
  includeObjectifs: boolean;
  includePrerequis: boolean;
  includeDescriptifs: boolean;
  includeHeuresDetails: boolean;
  includeCredits: boolean;
}

export interface GenerationRequest {
  filiere_id: number;
  type_generation: 'resume' | 'detaille';
  options: GenerationOptions;
}

export interface GenerationResponse {
  message: string;
  pdf_url: string;
  download_url: string;
}

export interface PreviewResponse {
  data: {
    filiere: Filiere;
    semestres: Array<{
      nom: string;
      ues: Array<{
        id: number;
        titre: string;
        type: string;
        ecues: Array<{
          id: number;
          code: string;
          titre: string;
          hc: number;
          htd: number;
          htp: number;
          total_heures: number;
          credit_ecu: number;
          coef_ecu: number;
          regime: string;
          methode_eval: string;
          statut: string;
          objectifs?: string[];
          prerequis?: string[];
          descriptifs?: string[];
        }>;
        total_credits_ue: number;
        total_heures_ue: number;
      }>;
      total_credits_semestre: number;
      total_heures_semestre: number;
    }>;
    total_credits: number;
    total_heures: number;
    options: GenerationOptions;
    type: string;
    generated_at: string;
  };
}

// Interfaces pour les réponses API
export interface FiliereListResponse {
  data: Filiere[];
}

export interface SemestreListResponse {
  data: Semestre[];
}

export interface PlanDataResponse {
  data: PlanData;
}

export interface UesByFiliereResponse {
  data: Array<{
    semestre: string;
    ues: Ue[];
  }>;
}

export interface EcuesByUeResponse {
  data: {
    ue: Ue;
    ecues: Ecue[];
  };
}

@Injectable({
  providedIn: 'root'
})
export class PlanEtudeService {
  private baseUrl = 'http://127.0.0.1:8000/api/plan-etude';

  constructor(private http: HttpClient) {}

  // MÉTHODE MANQUANTE AJOUTÉE ICI
  private getHeaders(): HttpHeaders {
    return new HttpHeaders({
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    });
  }

  getFilieres(): Observable<FiliereListResponse> {
    return this.http.get<FiliereListResponse>(`${this.baseUrl}/filieres`, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  getSemestres(): Observable<SemestreListResponse> {
    return this.http.get<SemestreListResponse>(`${this.baseUrl}/semestres`, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  getPlanByFiliere(filiereId: number): Observable<PlanDataResponse> {
    return this.http.get<PlanDataResponse>(`${this.baseUrl}/filiere/${filiereId}`, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  getUesByFiliere(filiereId: number): Observable<UesByFiliereResponse> {
    return this.http.get<UesByFiliereResponse>(`${this.baseUrl}/filiere/${filiereId}/ues`, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  getEcuesByUe(ueId: number): Observable<EcuesByUeResponse> {
    return this.http.get<EcuesByUeResponse>(`${this.baseUrl}/ue/${ueId}/ecues`, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  generatePlan(request: GenerationRequest): Observable<GenerationResponse> {
    return this.http.post<GenerationResponse>(`${this.baseUrl}/generate`, request, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  previewPlan(request: GenerationRequest): Observable<PreviewResponse> {
    return this.http.post<PreviewResponse>(`${this.baseUrl}/preview`, request, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  getDownloadUrl(filename: string): string {
    return `${this.baseUrl}/download/${filename}`;
  }

  checkPdfExists(filename: string): Observable<{exists: boolean}> {
    return this.http.get<{exists: boolean}>(`${this.baseUrl}/check-pdf/${filename}`, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }
}