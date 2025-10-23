// src/app/models/interfaces.ts

export interface Role {
  id: number;
  name: string;
  label: string;
}

export interface User {
  id: number;
  name: string;
  email: string;
  role_id: number;
  created_at: string;
}

export interface Filiere {
  id: number;
  code: string;
  nom: string;
  niveau: string;
  created_by: number;
  chef_departement_id: number;
  administrateur?: User;
  createur?: User;
  created_at?: string;
  updated_at?: string;
}

export interface Semestre {
  id: number;
  nom: string;
  created_at?: string;
  updated_at?: string;
}

export interface PlanEtude {
  id: number;
  filiere_id: number;
  created_at?: string;
  updated_at?: string;
}

export interface UE {
  id: number;
  titre: string;
  type: string;
  semestre_id: number;
  plan_etude_id: number;
  semestre?: Semestre;
  ecues?: ECUE[];
  created_at?: string;
  updated_at?: string;
}

export interface ECUE {
  id: number;
  code: string;
  titre: string;
  statut: string;
  ue_id: number;
  semestre_id: number;
  valide_par?: number | null;
  gere_par?: number | null;
  hc: number;
  htd: number;
  htp: number;
  credit_ecu: number;
  coef_ecu: number;
  credit_ue: number;
  coef_ue: number;
  regime: string;
  moyenne_formula?: string | null;
  methode_eval: string;
  validateur?: User;
  gestionnaire?: User;
  objectifs?: Objectif[];
  prerequis?: Prerequis[];
  descriptifs?: Descriptif[];
  commentaires?: Commentaire[];
  created_at?: string;
  updated_at?: string;
}

export interface Descriptif {
  id: number;
  ecue_id: number;
  contenu: string;
  created_at?: string;
  updated_at?: string;
}

export interface Objectif {
  id: number;
  ecue_id: number;
  contenu: string;
  created_at?: string;
  updated_at?: string;
}

export interface Prerequis {
  id: number;
  ecue_id: number;
  contenu: string;
  created_at?: string;
  updated_at?: string;
}

export interface Commentaire {
  id: number;
  ecue_id: number;
  user_id: number;
  contenu: string;
  user?: User;
  created_at: string;
  updated_at?: string;
}

export interface Notification {
  id: number;
  ecue_id: number;
  user_id: number;
  type: string;
  message: string;
  lu: boolean;
  user?: User;
  ecue?: ECUE;
  created_at: string;
  updated_at?: string;
}

// CORRECTION DE LA FAUTE DE FRAPPE ICI
export interface PlanGenerationOptions {
  includeObjectifs: boolean;
  includePrerequis: boolean;  // ← CORRIGÉ : includePrereqius → includePrerequis
  includeDescriptifs: boolean;
  includeHeuresDetails: boolean;
  includeCredits: boolean;
  typeGeneration: 'resume' | 'detaille';
}

// Interfaces pour les réponses API
export interface ApiResponse<T> {
  data: T;
  message?: string;
  status?: string;
}

export interface FiliereListResponse {
  data: Filiere[];
}

export interface PlanDataResponse {
  data: {
    filiere: Filiere;
    plan_etude: PlanEtude;
    ues: UE[];
    ecues: ECUE[];
  };
}

export interface GenerationRequest {
  filiere_id: number;
  type_generation: 'resume' | 'detaille';
  options: Omit<PlanGenerationOptions, 'typeGeneration'>;
}

export interface GenerationResponse {
  message: string;
  pdf_url: string;
  download_url: string;
}